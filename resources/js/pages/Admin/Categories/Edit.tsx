import { Head } from '@inertiajs/react';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea';
import AppLayout from '@/layouts/app-layout';
import { Form } from '@inertiajs/react';
import { update } from '@/actions/App/Http/Controllers/Admin/CategoryController';

interface Category {
    id: number;
    name: string;
    description: string | null;
}

interface Props {
    category: Category;
}

export default function EditCategory({ category }: Props) {
    const breadcrumbs = [
        { label: 'Dashboard', href: '/dashboard' },
        { label: 'Manajemen Kategori', href: '/admin/categories' },
        { label: 'Edit Kategori' },
    ];

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Edit Kategori" />

            <div className="flex flex-col gap-6 p-4">
                <div className="flex items-center justify-between">
                    <h1 className="text-2xl font-bold">Edit Kategori</h1>
                </div>

                <div className="rounded-lg border bg-card p-6">
                    <Form {...update.form(category.id)} className="space-y-6">
                        {({ errors, processing }) => (
                            <>
                                <div className="space-y-2">
                                    <Label htmlFor="name">
                                        Nama Kategori <span className="text-destructive">*</span>
                                    </Label>
                                    <Input
                                        id="name"
                                        name="name"
                                        type="text"
                                        defaultValue={category.name}
                                        required
                                        placeholder="Masukkan nama kategori"
                                    />
                                    {errors.name && (
                                        <p className="text-sm text-destructive">{errors.name}</p>
                                    )}
                                </div>

                                <div className="space-y-2">
                                    <Label htmlFor="description">Deskripsi</Label>
                                    <Textarea
                                        id="description"
                                        name="description"
                                        rows={4}
                                        defaultValue={category.description || ''}
                                        placeholder="Masukkan deskripsi kategori (opsional)"
                                    />
                                    <p className="text-sm text-muted-foreground">
                                        Deskripsi singkat untuk kategori ini
                                    </p>
                                    {errors.description && (
                                        <p className="text-sm text-destructive">
                                            {errors.description}
                                        </p>
                                    )}
                                </div>

                                <div className="flex gap-2">
                                    <Button type="submit" disabled={processing}>
                                        {processing ? 'Menyimpan...' : 'Simpan Perubahan'}
                                    </Button>
                                    <Button
                                        type="button"
                                        variant="outline"
                                        onClick={() => (window.location.href = '/admin/categories')}
                                    >
                                        Batal
                                    </Button>
                                </div>
                            </>
                        )}
                    </Form>
                </div>
            </div>
        </AppLayout>
    );
}
