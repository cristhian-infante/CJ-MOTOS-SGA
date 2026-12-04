import { DataTable } from '@/components/data-table';
import { usePermission } from '@/hooks/usePermission';
import AppLayout from '@/layouts/app-layout';
import { Head, router, usePage } from '@inertiajs/react';
import { useEffect, useMemo } from 'react';
import { toast } from 'sonner';
import { ColumnsTrash, MarcasTrash } from './components/ColumnsTrash';
import { useEchoPublic } from '@laravel/echo-react';

const breadCrumbs = [
    { title: 'Panel de Control', href: route('dashboard') },
    { title: 'Inventario', href: '#' },
    { title: 'Marcas', href: '/inventario/marcas' },
    { title: 'Papelera', href: '#' },
];

interface Props {
    marcas: MarcasTrash[];
}

export default function Trash({ marcas }: Props) {
    const columns = useMemo(() => ColumnsTrash(() => {}), []);
    const { props } = usePage();
    const authUserId = (props as any).auth.user.id;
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
                only: ['marcas'],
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
                        <h2 className="text-2xl font-bold tracking-tight text-zinc-900 dark:text-white">Marcas Eliminadas</h2>
                        <p className="text-sm text-zinc-500 dark:text-zinc-400">Aquí puedes ver y gestionar las marcas eliminadas del sistema.</p>
                    </div>

                    <div className="flex flex-row items-center justify-center gap-3"></div>
                </div>

                <div className="mt-4">
                    <DataTable data={marcas} columns={columns} />
                </div>
            </div>
        </AppLayout>
    );
}
