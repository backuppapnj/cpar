import { Head, router } from '@inertiajs/react';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import AppLayout from '@/layouts/app-layout';
import { Pencil } from 'lucide-react';

interface User {
    id: number;
    name: string;
    email: string;
    role: string;
    department?: {
        name: string;
    };
    created_at: string;
    email_verified_at: string | null;
}

interface Props {
    user: User;
}

export default function ShowUser({ user }: Props) {
    const breadcrumbs = [
        { label: 'Dashboard', href: '/dashboard' },
        { label: 'Manajemen User', href: '/admin/users' },
        { label: 'Detail User' },
    ];

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title={`User: ${user.name}`} />

            <div className="flex flex-col gap-6 p-4">
                <div className="flex items-center justify-between">
                    <h1 className="text-2xl font-bold">Detail User</h1>
                    <Button
                        onClick={() => router.visit(`/admin/users/${user.id}/edit`)}
                        size="sm"
                    >
                        <Pencil className="mr-2 h-4 w-4" />
                        Edit User
                    </Button>
                </div>

                <div className="rounded-lg border bg-card">
                    <div className="p-6">
                        <div className="grid gap-6">
                            <div className="grid gap-2">
                                <p className="text-sm font-medium text-muted-foreground">
                                    Nama Lengkap
                                </p>
                                <p className="text-lg">{user.name}</p>
                            </div>

                            <div className="grid gap-2">
                                <p className="text-sm font-medium text-muted-foreground">Email</p>
                                <p className="text-lg">{user.email}</p>
                            </div>

                            <div className="grid gap-2">
                                <p className="text-sm font-medium text-muted-foreground">Role</p>
                                <div>
                                    <Badge
                                        variant={user.role === 'admin' ? 'default' : 'secondary'}
                                    >
                                        {user.role}
                                    </Badge>
                                </div>
                            </div>

                            <div className="grid gap-2">
                                <p className="text-sm font-medium text-muted-foreground">
                                    Departemen
                                </p>
                                <p className="text-lg">{user.department?.name || '-'}</p>
                            </div>

                            <div className="grid gap-2">
                                <p className="text-sm font-medium text-muted-foreground">
                                    Status Email
                                </p>
                                <div>
                                    <Badge
                                        variant={
                                            user.email_verified_at ? 'default' : 'destructive'
                                        }
                                    >
                                        {user.email_verified_at ? 'Terverifikasi' : 'Belum Verifikasi'}
                                    </Badge>
                                </div>
                            </div>

                            <div className="grid gap-2">
                                <p className="text-sm font-medium text-muted-foreground">
                                    Terdaftar Sejak
                                </p>
                                <p className="text-lg">
                                    {new Date(user.created_at).toLocaleDateString('id-ID', {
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
                    <Button variant="outline" onClick={() => router.visit('/admin/users')}>
                        Kembali ke Daftar User
                    </Button>
                </div>
            </div>
        </AppLayout>
    );
}
