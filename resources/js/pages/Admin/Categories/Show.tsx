import { Head, router } from '@inertiajs/react';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import AppLayout from '@/layouts/app-layout';
import { Pencil } from 'lucide-react';

interface Category {
    id: number;
    name: string;
    description: string | null;
    cpars_count: number;
    created_at: string;
}

interface Props {
    category: Category;
}

export default function ShowCategory({ category }: Props) {
    const breadcrumbs = [
        { label: 'Dashboard', href: '/dashboard' },
        { label: 'Manajemen Kategori', href: '/admin/categories' },
        { label: 'Detail Kategori' },
    ];

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title={`Kategori: ${category.name}`} />

            <div className="flex flex-col gap-6 p-4">
                <div className="flex items-center justify-between">
                    <h1 className="text-2xl font-bold">Detail Kategori</h1>
                    <Button
                        onClick={() => router.visit(`/admin/categories/${category.id}/edit`)}
                        size="sm"
                    >
                        <Pencil className="mr-2 h-4 w-4" />
                        Edit Kategori
                    </Button>
                </div>

                <div className="rounded-lg border bg-card">
                    <div className="p-6">
                        <div className="grid gap-6">
                            <div className="grid gap-2">
                                <p className="text-sm font-medium text-muted-foreground">
                                    Nama Kategori
                                </p>
                                <p className="text-lg">{category.name}</p>
                            </div>

                            <div className="grid gap-2">
                                <p className="text-sm font-medium text-muted-foreground">
                                    Deskripsi
                                </p>
                                {category.description ? (
                                    <p className="text-lg">{category.description}</p>
                                ) : (
                                    <p className="text-muted-foreground">Tidak ada deskripsi</p>
                                )}
                            </div>

                            <div className="grid gap-2">
                                <p className="text-sm font-medium text-muted-foreground">
                                    Jumlah CPAR
                                </p>
                                <div>
                                    <Badge variant="outline">
                                        {category.cpars_count} CPAR
                                    </Badge>
                                </div>
                            </div>

                            <div className="grid gap-2">
                                <p className="text-sm font-medium text-muted-foreground">
                                    Dibuat Pada
                                </p>
                                <p className="text-lg">
                                    {new Date(category.created_at).toLocaleDateString('id-ID', {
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
                    <Button variant="outline" onClick={() => router.visit('/admin/categories')}>
                        Kembali ke Daftar Kategori
                    </Button>
                </div>
            </div>
        </AppLayout>
    );
}
