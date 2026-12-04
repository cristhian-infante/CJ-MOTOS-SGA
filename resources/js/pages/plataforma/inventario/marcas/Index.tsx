import { DataTable } from '@/components/data-table';
import { Button, buttonVariants } from '@/components/ui/button'; // Importamos Button
import { usePermission } from '@/hooks/usePermission';
import AppLayout from '@/layouts/app-layout';
import { cn } from '@/lib/utils';
import { Head, Link, router, usePage } from '@inertiajs/react';
import { Plus, Trash2 } from 'lucide-react'; // Importamos Plus
import { useEffect, useMemo, useState } from 'react';
import { toast } from 'sonner';
import { Columns, Marcas } from './components/Columns';
import { MarcasDialog } from './components/MarcasDialog';
import { useEchoPublic } from '@laravel/echo-react';

const breadCrumbs = [
    { title: 'Panel de Control', href: route('dashboard') },
    { title: 'Inventario', href: '#' },
    { title: 'Marcas', href: '/plataforma/inventario/marcas' },
];

interface Props {
    marcas: Marcas[];
    deletedCount: number;
}

export default function Index({ marcas, deletedCount }: Props) {
    const { hasPerm } = usePermission();
    const createMarca = hasPerm('marcas.create');
    const viewTrashMarca = hasPerm('marcas.view-trash');
    const { props } = usePage();
    const authUserId = (props as any).auth.user.id;

    // Estados para controlar el Dialog de forma externa
    const [selectedMarca, setSelectedMarca] = useState<Marcas | null>(null);
    const [isModalOpen, setIsModalOpen] = useState(false);

    const { flash } = usePage().props as {
        flash?: {
            success?: string;
            error?: string;
        };
    };
    useEffect(() => {
        if (flash?.success) {
            toast.success(flash.success);
        }

        if (flash?.error) {
            toast.error(flash.error);
        }
    }, [flash]);

    // Función para Editar (Pasa la marca al Dialog)
    const handleEdit = (marcas: Marcas) => {
        setSelectedMarca(marcas);
        setIsModalOpen(true);
    };

    // Función para Crear (Asegura que el formulario esté vacío)
    const handleCreate = () => {
        setSelectedMarca(null);
        setIsModalOpen(true);
    };

    const columns = useMemo(() => Columns(handleEdit), []);
    useEchoPublic(
        'system',
        '.system.updated',
        (event: any) => {
            if (event.module !== 'marcas') {
                return;
            }
           
            if (event.userId === authUserId) {
                return;
            }

            router.reload({
                only: ['marcas', 'deletedCount'],
                preserveScroll: true,
                preserveState: true,
            });
        }
    );
    return (
        <AppLayout breadcrumbs={breadCrumbs}>
            <Head title="Marcas" />
            <div className="flex h-full flex-1 flex-col gap-4 rounded-xl border border-zinc-200 bg-white p-4 shadow-sm dark:border-zinc-800 dark:bg-zinc-950">
                <div className="flex items-center justify-between">
                    <div className="flex flex-col gap-1">
                        <h2 className="text-2xl font-bold tracking-tight text-zinc-900 dark:text-white">Marcas</h2>
                        <p className="text-sm text-zinc-500 dark:text-zinc-400">Gestión de marcas del sistema.</p>
                    </div>

                    <div className="flex flex-row items-center justify-center gap-3">
                        {viewTrashMarca && deletedCount > 0 && (
                            <Link
                                href={route('marcas.trash')}
                                className={cn(
                                    buttonVariants({ variant: 'outline', size: 'sm' }),
                                    'border-red-500/30 text-red-500 hover:bg-red-500/10 hover:text-red-600',
                                )}
                            >
                                <Trash2 className="mr-2 h-4 w-4" /> Papelera ({deletedCount})
                            </Link>
                        )}

                        {/* Botón nativo para crear */}
                        {createMarca && (
                            <Button
                                onClick={handleCreate}
                                className="h-9 gap-1.5 bg-blue-600 font-medium text-white shadow-sm transition-colors hover:bg-blue-700"
                            >
                                <Plus size={16} className="stroke-[2.5]" />
                                Nueva marca
                            </Button>
                        )}
                    </div>
                </div>

                <div className="mt-4">
                    <DataTable data={marcas} columns={columns} />
                </div>
            </div>

            {/* Renderizamos el Dialog inyectándole los estados controlados */}
            <MarcasDialog open={isModalOpen} onOpenChange={setIsModalOpen} marcas={selectedMarca} />
        </AppLayout>
    );
}
