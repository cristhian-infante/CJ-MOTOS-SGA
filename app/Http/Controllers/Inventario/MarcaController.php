<?php

namespace App\Http\Controllers\Inventario;

use App\Http\Controllers\Controller;
use App\Models\Inventario\Marca;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use App\Events\SystemUpdated;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class MarcaController extends Controller
{
    public function index()
    {
        $marcas = Marca::with(['creado_por', 'actualizado_por', 'eliminado_por'])
            ->latest()
            ->get();
            
        return Inertia::render('plataforma/inventario/marcas/Index', [
            'marcas' => $marcas,
            'deletedCount' => Marca::onlyTrashed()->count()
        ]);
    }

    public function trash()
    {
        $countDeleted = Marca::onlyTrashed()->count();
        if ($countDeleted === 0) {
            return redirect()->route('marcas.index')->with('info', 'No hay marcas eliminadas para mostrar en la papelera.');
        }
        
        $marcas = Marca::with('eliminado_por')
            ->onlyTrashed()
            ->latest()
            ->get();
            
        return Inertia::render('plataforma/inventario/marcas/Trash', [
            'marcas' => $marcas,
        ]);
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'nombre' => 'required|string|max:255|unique:marcas,nombre,NULL,id,deleted_at,NULL',
                'descripcion' => 'nullable|string|max:255',
                'logo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            ]);

            $marca = new Marca();
            $marca->nombre = $validated['nombre'];
            $marca->descripcion = $validated['descripcion'];
            $marca->esta_activo = true;
            $marca->created_by = Auth::id();
            $marca->updated_by = Auth::id();
            
            if ($request->hasFile('logo')) {
                $file = $request->file('logo');
                $nombreImagen = Str::slug($request->nombre) . '-' . time() . '.' . $file->getClientOriginalExtension();
                $file->storeAs('images/marcas', $nombreImagen, 'public');
                $marca->logo = $nombreImagen;
            }
            
            $marca->save();
            
            event(new SystemUpdated(
                module: 'marcas',
                action: 'created',
                data: [
                    'id' => $marca->id,
                    'nombre' => $marca->nombre,
                ],
                userId: Auth::id()
            ));
            
            return redirect()->route('marcas.index')->with('success', "Marca '{$marca->nombre}' creada exitosamente");
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            \Log::error('Error al crear marca: ' . $e->getMessage(), [
                'user_id' => Auth::id(),
                'data' => $request->except(['_token', 'logo'])
            ]);
            
            return redirect()->back()->with('error', 'Error al crear la marca. Por favor, intente nuevamente.')->withInput();
        }
    }

    public function update(Request $request, Marca $marca)
    {
        try {
            $validated = $request->validate([
                'nombre' => 'required|string|max:255|unique:marcas,nombre,' . $marca->id . ',id,deleted_at,NULL',
                'descripcion' => 'nullable|string|max:255',
                'logo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            ]);

            $marca->nombre = $validated['nombre'];
            $marca->descripcion = $validated['descripcion'];
            $marca->updated_by = Auth::id();

            if ($request->hasFile('logo')) {
                // Eliminar logo anterior si existe
                if ($marca->logo && Storage::disk('public')->exists('images/marcas/' . $marca->logo)) {
                    Storage::disk('public')->delete('images/marcas/' . $marca->logo);
                }
                
                $file = $request->file('logo');
                $nombreImagen = Str::slug($request->nombre) . '-' . time() . '.' . $file->getClientOriginalExtension();
                $file->storeAs('images/marcas', $nombreImagen, 'public');
                $marca->logo = $nombreImagen;
            }
            
            $marca->save();

            event(new SystemUpdated(
                module: 'marcas',
                action: 'updated',
                data: [
                    'id' => $marca->id,
                    'nombre' => $marca->nombre,
                ],
                userId: Auth::id()  
            ));

            return redirect()->route('marcas.index')->with('success', "Marca '{$marca->nombre}' actualizada correctamente");
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            \Log::error('Error al actualizar marca: ' . $e->getMessage(), [
                'user_id' => Auth::id(),
                'marca_id' => $marca->id,
                'data' => $request->except(['_token', 'logo'])
            ]);
            
            return redirect()->back()->with('error', 'Error al actualizar la marca. Por favor, intente nuevamente.')->withInput();
        }
    }

    public function updateStatus(Request $request, Marca $marca)
    {
        try {
            $nuevoEstado = !$marca->esta_activo;
            $marca->update([
                'esta_activo' => $nuevoEstado,
                'updated_by' => Auth::id()
            ]);

            event(new SystemUpdated(
                module: 'marcas',
                action: 'updated',
                data: [
                    'id' => $marca->id,
                    'nombre' => $marca->nombre,
                ],
                userId: Auth::id()
            ));

            $mensaje = $nuevoEstado 
                ? "Marca '{$marca->nombre}' habilitada correctamente" 
                : "Marca '{$marca->nombre}' deshabilitada correctamente";

            return redirect()->back()->with('success', $mensaje);
            
        } catch (\Exception $e) {
            \Log::error('Error al cambiar estado de marca: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error al cambiar el estado de la marca.');
        }
    }

    public function delete(Marca $marca)
    {
        try {
            if ($marca->productos()->count() > 0) {
                return redirect()->back()->with('error', 'No se puede eliminar la marca porque tiene productos asociados.');
            }

            $marca->deleted_by = Auth::id();
            $marca->save(); // Guardar deleted_by antes del soft delete
            $marca->delete();

            event(new SystemUpdated(
                module: 'marcas',
                action: 'deleted',
                data: [
                    'id' => $marca->id,
                    'nombre' => $marca->nombre,
                ],
                userId: Auth::id()
            ));

            return redirect()->route('marcas.index')->with('success', "Marca '{$marca->nombre}' enviada a la papelera");
            
        } catch (\Exception $e) {
            \Log::error('Error al eliminar marca: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error al eliminar la marca.');
        }
    }

  public function restore($id)
{
    try {
        $marca = Marca::onlyTrashed()->findOrFail($id);
        $nombreMarca = $marca->nombre;
        
        // Restaurar y actualizar
        $marca->restore();
        $marca->update([
            'deleted_by' => null,
            'esta_activo' => true,
            'updated_by' => Auth::id()
        ]);

        event(new SystemUpdated(
            module: 'marcas',
            action: 'restored',
            data: [
                'id' => $marca->id,
                'nombre' => $nombreMarca,
            ],
            userId: Auth::id()
        ));
        
        // Calcular el conteo DESPUÉS de la restauración
        $countDeleted = Marca::onlyTrashed()->count();
        
        // Siempre redirigir a trash si hay más elementos, sino a index
        if ($countDeleted > 0) {
            return redirect()->route('marcas.trash')
                ->with('success', "Marca '{$nombreMarca}' restaurada correctamente, ahora podrá ser utilizada nuevamente.");
        } else {
            return redirect()->route('marcas.index')
                ->with('success', "Marca '{$nombreMarca}' restaurada correctamente, ahora podrá ser utilizada nuevamente.");
        }
        
    } catch (\Exception $e) {
        \Log::error('Error al restaurar marca: ' . $e->getMessage());
        return redirect()->back()->with('error', 'Error al restaurar la marca.');
    }
}

public function forceDelete($id)
{
    try {
        $marca = Marca::onlyTrashed()->findOrFail($id);
        $nombreMarca = $marca->nombre;
        
        // Eliminar logo si existe
        if ($marca->logo && Storage::disk('public')->exists('images/marcas/' . $marca->logo)) {
            Storage::disk('public')->delete('images/marcas/' . $marca->logo);
        }

        $marca->forceDelete();

        event(new SystemUpdated(
            module: 'marcas',
            action: 'force_deleted',
            data: [
                'id' => $marca->id,
                'nombre' => $nombreMarca,
            ],
            userId: Auth::id()
        ));

        // Calcular el conteo DESPUÉS de la eliminación
        $countDeleted = Marca::onlyTrashed()->count();
        
        if ($countDeleted > 0) {
            return redirect()->route('marcas.trash')
                ->with('success', "Marca '{$nombreMarca}' eliminada permanentemente");
        } else {
            return redirect()->route('marcas.index')
                ->with('success', "Marca '{$nombreMarca}' eliminada permanentemente. La papelera está vacía.");
        }
        
    } catch (\Exception $e) {
        \Log::error('Error al eliminar permanentemente marca: ' . $e->getMessage());
        return redirect()->back()->with('error', 'Error al eliminar permanentemente la marca.');
    }
}
}