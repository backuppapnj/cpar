import { Head } from '@inertiajs/react';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import AppLayout from '@/layouts/app-layout';
import { Form } from '@inertiajs/react';
import { update } from '@/actions/App/Http/Controllers/Admin/DepartmentController';

interface Department {
    id: number;
    name: string;
    parent_id: number | null;
}

interface Props {
    department: Department;
    departments: Department[];
}

export default function EditDepartment({ department, departments }: Props) {
    const breadcrumbs = [
        { label: 'Dashboard', href: '/dashboard' },
        { label: 'Manajemen Departemen', href: '/admin/departments' },
        { label: 'Edit Departemen' },
    ];

    // Filter out current department from parent options to prevent circular reference
    const availableParents = departments.filter((dept) => dept.id !== department.id);

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Edit Departemen" />

            <div className="flex flex-col gap-6 p-4">
                <div className="flex items-center justify-between">
                    <h1 className="text-2xl font-bold">Edit Departemen</h1>
                </div>

                <div className="rounded-lg border bg-card p-6">
                    <Form {...update.form(department.id)} className="space-y-6">
                        {({ errors, processing }) => (
                            <>
                                <div className="space-y-2">
                                    <Label htmlFor="name">
                                        Nama Departemen <span className="text-destructive">*</span>
                                    </Label>
                                    <Input
                                        id="name"
                                        name="name"
                                        type="text"
                                        defaultValue={department.name}
                                        required
                                        placeholder="Masukkan nama departemen"
                                    />
                                    {errors.name && (
                                        <p className="text-sm text-destructive">{errors.name}</p>
                                    )}
                                </div>

                                <div className="space-y-2">
                                    <Label htmlFor="parent_id">Departemen Induk</Label>
                                    <Select
                                        name="parent_id"
                                        defaultValue={
                                            department.parent_id
                                                ? department.parent_id.toString()
                                                : ''
                                        }
                                    >
                                        <SelectTrigger>
                                            <SelectValue placeholder="Pilih departemen induk (opsional)" />
                                        </SelectTrigger>
                                        <SelectContent>
                                            <SelectItem value="">Tidak ada (Root Department)</SelectItem>
                                            {availableParents.map((dept) => (
                                                <SelectItem key={dept.id} value={dept.id.toString()}>
                                                    {dept.name}
                                                </SelectItem>
                                            ))}
                                        </SelectContent>
                                    </Select>
                                    <p className="text-sm text-muted-foreground">
                                        Pilih departemen induk jika ini adalah sub-departemen
                                    </p>
                                    {errors.parent_id && (
                                        <p className="text-sm text-destructive">{errors.parent_id}</p>
                                    )}
                                </div>

                                <div className="flex gap-2">
                                    <Button type="submit" disabled={processing}>
                                        {processing ? 'Menyimpan...' : 'Simpan Perubahan'}
                                    </Button>
                                    <Button
                                        type="button"
                                        variant="outline"
                                        onClick={() => (window.location.href = '/admin/departments')}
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
