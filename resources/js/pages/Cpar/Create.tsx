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
import { Textarea } from '@/components/ui/textarea';
import AppLayout from '@/layouts/app-layout';
import { type BreadcrumbItem, type Category, type Department } from '@/types';
import { Head, useForm } from '@inertiajs/react';
import { AlertCircle, Upload, X } from 'lucide-react';
import { type ChangeEvent, type FormEvent, useState } from 'react';

interface Props {
    categories: Category[];
    departments: Department[];
}

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: '/dashboard',
    },
    {
        title: 'Daftar CPAR',
        href: '/cpar',
    },
    {
        title: 'Buat CPAR Baru',
        href: '/cpar/create',
    },
];

export default function Create({ categories, departments }: Props) {
    const [selectedFiles, setSelectedFiles] = useState<File[]>([]);

    const { data, setData, post, processing, errors, reset } = useForm({
        title: '',
        category_id: '',
        department_id: '',
        description: '',
        urgency_level: '',
        detected_at: new Date().toISOString().split('T')[0],
        attachments: [] as File[],
    });

    const handleFileChange = (e: ChangeEvent<HTMLInputElement>) => {
        const files = Array.from(e.target.files || []);
        const newFiles = [...selectedFiles, ...files].slice(0, 5); // Max 5 files
        setSelectedFiles(newFiles);
        setData('attachments', newFiles);
    };

    const removeFile = (index: number) => {
        const newFiles = selectedFiles.filter((_, i) => i !== index);
        setSelectedFiles(newFiles);
        setData('attachments', newFiles);
    };

    const handleSubmit = (e: FormEvent) => {
        e.preventDefault();
        post('/cpar', {
            forceFormData: true,
            onSuccess: () => {
                reset();
                setSelectedFiles([]);
            },
        });
    };

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Buat CPAR Baru" />

            <div className="mx-auto max-w-4xl space-y-6">
                <div>
                    <h1 className="text-3xl font-bold tracking-tight">
                        Buat CPAR Baru
                    </h1>
                    <p className="text-muted-foreground">
                        Isi formulir di bawah untuk membuat laporan CPAR baru
                    </p>
                </div>

                <form onSubmit={handleSubmit} className="space-y-6">
                    {/* Title Field */}
                    <div className="space-y-2">
                        <Label htmlFor="title">
                            Judul CPAR <span className="text-destructive">*</span>
                        </Label>
                        <Input
                            id="title"
                            value={data.title}
                            onChange={(e) => setData('title', e.target.value)}
                            placeholder="Masukkan judul CPAR..."
                            className={errors.title ? 'border-destructive' : ''}
                        />
                        {errors.title && (
                            <p className="flex items-center gap-1 text-sm text-destructive">
                                <AlertCircle className="h-4 w-4" />
                                {errors.title}
                            </p>
                        )}
                    </div>

                    {/* Category Field */}
                    <div className="space-y-2">
                        <Label htmlFor="category_id">
                            Kategori <span className="text-destructive">*</span>
                        </Label>
                        <Select
                            value={data.category_id}
                            onValueChange={(value) =>
                                setData('category_id', value)
                            }
                        >
                            <SelectTrigger
                                id="category_id"
                                className={errors.category_id ? 'border-destructive' : ''}
                            >
                                <SelectValue placeholder="Pilih kategori" />
                            </SelectTrigger>
                            <SelectContent>
                                {categories.map((category) => (
                                    <SelectItem
                                        key={category.id}
                                        value={category.id.toString()}
                                    >
                                        {category.name}
                                    </SelectItem>
                                ))}
                            </SelectContent>
                        </Select>
                        {errors.category_id && (
                            <p className="flex items-center gap-1 text-sm text-destructive">
                                <AlertCircle className="h-4 w-4" />
                                {errors.category_id}
                            </p>
                        )}
                    </div>

                    {/* Department Field */}
                    <div className="space-y-2">
                        <Label htmlFor="department_id">
                            Departemen <span className="text-destructive">*</span>
                        </Label>
                        <Select
                            value={data.department_id}
                            onValueChange={(value) =>
                                setData('department_id', value)
                            }
                        >
                            <SelectTrigger
                                id="department_id"
                                className={errors.department_id ? 'border-destructive' : ''}
                            >
                                <SelectValue placeholder="Pilih departemen" />
                            </SelectTrigger>
                            <SelectContent>
                                {departments.map((department) => (
                                    <SelectItem
                                        key={department.id}
                                        value={department.id.toString()}
                                    >
                                        {department.name}
                                    </SelectItem>
                                ))}
                            </SelectContent>
                        </Select>
                        {errors.department_id && (
                            <p className="flex items-center gap-1 text-sm text-destructive">
                                <AlertCircle className="h-4 w-4" />
                                {errors.department_id}
                            </p>
                        )}
                    </div>

                    {/* Description Field */}
                    <div className="space-y-2">
                        <Label htmlFor="description">
                            Deskripsi Masalah{' '}
                            <span className="text-destructive">*</span>
                        </Label>
                        <Textarea
                            id="description"
                            value={data.description}
                            onChange={(e) =>
                                setData('description', e.target.value)
                            }
                            placeholder="Jelaskan masalah yang ditemukan secara detail..."
                            rows={8}
                            className={errors.description ? 'border-destructive' : ''}
                        />
                        <p className="text-sm text-muted-foreground">
                            Minimal 10 karakter, maksimal 5000 karakter
                        </p>
                        {errors.description && (
                            <p className="flex items-center gap-1 text-sm text-destructive">
                                <AlertCircle className="h-4 w-4" />
                                {errors.description}
                            </p>
                        )}
                    </div>

                    {/* Urgency Level Field */}
                    <div className="space-y-2">
                        <Label htmlFor="urgency_level">
                            Tingkat Urgensi{' '}
                            <span className="text-destructive">*</span>
                        </Label>
                        <Select
                            value={data.urgency_level}
                            onValueChange={(value) =>
                                setData('urgency_level', value)
                            }
                        >
                            <SelectTrigger
                                id="urgency_level"
                                className={errors.urgency_level ? 'border-destructive' : ''}
                            >
                                <SelectValue placeholder="Pilih tingkat urgensi" />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem value="low">
                                    <span className="flex items-center gap-2">
                                        <span className="h-2 w-2 rounded-full bg-blue-500" />
                                        Rendah
                                    </span>
                                </SelectItem>
                                <SelectItem value="medium">
                                    <span className="flex items-center gap-2">
                                        <span className="h-2 w-2 rounded-full bg-yellow-500" />
                                        Sedang
                                    </span>
                                </SelectItem>
                                <SelectItem value="high">
                                    <span className="flex items-center gap-2">
                                        <span className="h-2 w-2 rounded-full bg-orange-500" />
                                        Tinggi
                                    </span>
                                </SelectItem>
                                <SelectItem value="critical">
                                    <span className="flex items-center gap-2">
                                        <span className="h-2 w-2 rounded-full bg-red-500" />
                                        Kritis
                                    </span>
                                </SelectItem>
                            </SelectContent>
                        </Select>
                        {errors.urgency_level && (
                            <p className="flex items-center gap-1 text-sm text-destructive">
                                <AlertCircle className="h-4 w-4" />
                                {errors.urgency_level}
                            </p>
                        )}
                    </div>

                    {/* Detected At Field */}
                    <div className="space-y-2">
                        <Label htmlFor="detected_at">
                            Tanggal Deteksi{' '}
                            <span className="text-destructive">*</span>
                        </Label>
                        <Input
                            id="detected_at"
                            type="date"
                            value={data.detected_at}
                            onChange={(e) =>
                                setData('detected_at', e.target.value)
                            }
                            max={new Date().toISOString().split('T')[0]}
                            className={errors.detected_at ? 'border-destructive' : ''}
                        />
                        {errors.detected_at && (
                            <p className="flex items-center gap-1 text-sm text-destructive">
                                <AlertCircle className="h-4 w-4" />
                                {errors.detected_at}
                            </p>
                        )}
                    </div>

                    {/* File Upload Field */}
                    <div className="space-y-2">
                        <Label htmlFor="attachments">
                            Lampiran (Opsional)
                        </Label>
                        <div className="space-y-4">
                            <div className="flex items-center gap-4">
                                <Button
                                    type="button"
                                    variant="outline"
                                    onClick={() =>
                                        document
                                            .getElementById('attachments')
                                            ?.click()
                                    }
                                    disabled={selectedFiles.length >= 5}
                                >
                                    <Upload className="mr-2 h-4 w-4" />
                                    Pilih File
                                </Button>
                                <span className="text-sm text-muted-foreground">
                                    {selectedFiles.length}/5 file dipilih
                                </span>
                            </div>
                            <input
                                id="attachments"
                                type="file"
                                multiple
                                onChange={handleFileChange}
                                className="hidden"
                                accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png"
                            />
                            <p className="text-sm text-muted-foreground">
                                Maksimal 5 file. Format yang didukung: PDF,
                                Word, Excel, Gambar
                            </p>

                            {/* File List */}
                            {selectedFiles.length > 0 && (
                                <div className="space-y-2">
                                    {selectedFiles.map((file, index) => (
                                        <div
                                            key={index}
                                            className="flex items-center justify-between rounded-lg border bg-card p-3"
                                        >
                                            <div className="flex items-center gap-3">
                                                <div className="flex h-10 w-10 items-center justify-center rounded bg-muted">
                                                    <Upload className="h-5 w-5 text-muted-foreground" />
                                                </div>
                                                <div>
                                                    <p className="text-sm font-medium">
                                                        {file.name}
                                                    </p>
                                                    <p className="text-xs text-muted-foreground">
                                                        {(
                                                            file.size /
                                                            1024 /
                                                            1024
                                                        ).toFixed(2)}{' '}
                                                        MB
                                                    </p>
                                                </div>
                                            </div>
                                            <Button
                                                type="button"
                                                variant="ghost"
                                                size="sm"
                                                onClick={() => removeFile(index)}
                                            >
                                                <X className="h-4 w-4" />
                                            </Button>
                                        </div>
                                    ))}
                                </div>
                            )}

                            {errors.attachments && (
                                <p className="flex items-center gap-1 text-sm text-destructive">
                                    <AlertCircle className="h-4 w-4" />
                                    {errors.attachments}
                                </p>
                            )}
                        </div>
                    </div>

                    {/* Form Actions */}
                    <div className="flex items-center gap-4 border-t pt-6">
                        <Button
                            type="submit"
                            disabled={processing}
                            className="min-w-32"
                        >
                            {processing ? 'Menyimpan...' : 'Simpan CPAR'}
                        </Button>
                        <Button
                            type="button"
                            variant="outline"
                            onClick={() => window.history.back()}
                            disabled={processing}
                        >
                            Batal
                        </Button>
                    </div>
                </form>
            </div>
        </AppLayout>
    );
}
