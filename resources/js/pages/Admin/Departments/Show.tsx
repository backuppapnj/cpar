import { Head, router } from '@inertiajs/react';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import AppLayout from '@/layouts/app-layout';
import { Pencil } from 'lucide-react';

interface Department {
    id: number;
    name: string;
    parent?: {
        name: string;
    };
    children?: {
        id: number;
        name: string;
    }[];
    users_count: number;
    created_at: string;
}

interface Props {
    department: Department;
}

export default function ShowDepartment({ department }: Props) {
    const breadcrumbs = [
        { label: 'Dashboard', href: '/dashboard' },
        { label: 'Manajemen Departemen', href: '/admin/departments' },
        { label: 'Detail Departemen' },
    ];

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title={`Departemen: ${department.name}`} />

            <div className="flex flex-col gap-6 p-4">
                <div className="flex items-center justify-between">
                    <h1 className="text-2xl font-bold">Detail Departemen</h1>
                    <Button
                        onClick={() => router.visit(`/admin/departments/${department.id}/edit`)}
                        size="sm"
                    >
                        <Pencil className="mr-2 h-4 w-4" />
                        Edit Departemen
                    </Button>
                </div>

                <div className="rounded-lg border bg-card">
                    <div className="p-6">
                        <div className="grid gap-6">
                            <div className="grid gap-2">
                                <p className="text-sm font-medium text-muted-foreground">
                                    Nama Departemen
                                </p>
                                <p className="text-lg">{department.name}</p>
                            </div>

                            <div className="grid gap-2">
                                <p className="text-sm font-medium text-muted-foreground">
                                    Departemen Induk
                                </p>
                                <p className="text-lg">{department.parent?.name || '-'}</p>
                            </div>

                            <div className="grid gap-2">
                                <p className="text-sm font-medium text-muted-foreground">
                                    Sub-Departemen
                                </p>
                                {department.children && department.children.length > 0 ? (
                                    <div className="flex flex-wrap gap-2">
                                        {department.children.map((child) => (
                                            <Badge key={child.id} variant="secondary">
                                                {child.name}
                                            </Badge>
                                        ))}
                                    </div>
                                ) : (
                                    <p className="text-muted-foreground">
                                        Tidak ada sub-departemen
                                    </p>
                                )}
                            </div>

                            <div className="grid gap-2">
                                <p className="text-sm font-medium text-muted-foreground">
                                    Jumlah User
                                </p>
                                <div>
                                    <Badge variant="outline">{department.users_count} user</Badge>
                                </div>
                            </div>

                            <div className="grid gap-2">
                                <p className="text-sm font-medium text-muted-foreground">
                                    Dibuat Pada
                                </p>
                                <p className="text-lg">
                                    {new Date(department.created_at).toLocaleDateString('id-ID', {
                                        year: 'numeric',
                                        month: 'long',
                                        day: 'numeric',
                                    })}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <Button variant="outline" onClick={() => router.visit('/admin/departments')}>
                        Kembali ke Daftar Departemen
                    </Button>
                </div>
            </div>
        </AppLayout>
    );
}
