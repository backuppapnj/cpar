import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import AppLayout from '@/layouts/app-layout';
import { type BreadcrumbItem, type Cpar, type CparStatus } from '@/types';
import { Head, Link } from '@inertiajs/react';
import {
    ArrowLeft,
    Calendar,
    Download,
    Edit,
    FileText,
    Mail,
    Paperclip,
    User,
} from 'lucide-react';

interface Props {
    cpar: Cpar & {
        reporter: {
            id: number;
            name: string;
            email: string;
        };
        category: {
            id: number;
            name: string;
        };
        department: {
            id: number;
            name: string;
        };
        assignedUser?: {
            id: number;
            name: string;
        };
        attachments: Array<{
            id: number;
            file_name: string;
            file_path: string;
            file_type: string;
            file_size: number;
            uploaded_by: number;
            created_at: string;
        }>;
    };
}

const statusBadgeVariant = (status: CparStatus) => {
    const variants: Record<
        CparStatus,
        'default' | 'secondary' | 'destructive' | 'outline'
    > = {
        draft: 'outline',
        submitted: 'secondary',
        reviewing: 'default',
        investigating: 'default',
        verifying: 'default',
        approved: 'default',
        closed: 'secondary',
        rejected: 'destructive',
    };
    return variants[status];
};

const statusLabel = (status: CparStatus) => {
    const labels: Record<CparStatus, string> = {
        draft: 'Draft',
        submitted: 'Submitted',
        reviewing: 'Reviewing',
        investigating: 'Investigating',
        verifying: 'Verifying',
        approved: 'Approved',
        closed: 'Closed',
        rejected: 'Rejected',
    };
    return labels[status];
};

const urgencyLabel = (urgency?: string) => {
    const labels: Record<string, string> = {
        low: 'Rendah',
        medium: 'Sedang',
        high: 'Tinggi',
        critical: 'Kritis',
    };
    return urgency ? labels[urgency] || urgency : '-';
};

const urgencyColor = (urgency?: string) => {
    const colors: Record<string, string> = {
        low: 'text-green-600 dark:text-green-400',
        medium: 'text-yellow-600 dark:text-yellow-400',
        high: 'text-orange-600 dark:text-orange-400',
        critical: 'text-red-600 dark:text-red-400',
    };
    return urgency ? colors[urgency] || '' : '';
};

const formatFileSize = (bytes: number): string => {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
};

const formatDate = (dateString: string): string => {
    return new Date(dateString).toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'long',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};

export default function Show({ cpar }: Props) {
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
            title: cpar.ticket_number,
            href: `/cpar/${cpar.id}`,
        },
    ];

    const canEdit = cpar.status === 'draft';

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title={`CPAR ${cpar.ticket_number}`} />

            <div className="space-y-6">
                {/* Header with back button and actions */}
                <div className="flex items-center justify-between">
                    <div className="flex items-center gap-4">
                        <Link href="/cpar">
                            <Button variant="ghost" size="icon">
                                <ArrowLeft className="size-5" />
                            </Button>
                        </Link>
                        <div>
                            <h1 className="text-3xl font-bold">
                                {cpar.ticket_number}
                            </h1>
                            <p className="text-sm text-muted-foreground">
                                Dibuat pada {formatDate(cpar.created_at)}
                            </p>
                        </div>
                    </div>
                    <div className="flex items-center gap-3">
                        <Badge variant={statusBadgeVariant(cpar.status)}>
                            {statusLabel(cpar.status)}
                        </Badge>
                        {canEdit && (
                            <Link href={`/cpar/${cpar.id}/edit`}>
                                <Button>
                                    <Edit className="mr-2 size-4" />
                                    Edit CPAR
                                </Button>
                            </Link>
                        )}
                    </div>
                </div>

                {/* Main Content Grid */}
                <div className="grid gap-6 md:grid-cols-3">
                    {/* Left Column - Main Information */}
                    <div className="space-y-6 md:col-span-2">
                        {/* Title and Description */}
                        <Card>
                            <CardHeader>
                                <CardTitle>{cpar.title}</CardTitle>
                                <CardDescription>
                                    Deskripsi Masalah
                                </CardDescription>
                            </CardHeader>
                            <CardContent>
                                <p className="whitespace-pre-wrap text-sm leading-relaxed">
                                    {cpar.description}
                                </p>
                            </CardContent>
                        </Card>

                        {/* Root Cause, Corrective & Preventive Actions */}
                        {(cpar.root_cause ||
                            cpar.corrective_action ||
                            cpar.preventive_action) && (
                            <Card>
                                <CardHeader>
                                    <CardTitle>Analisis & Tindakan</CardTitle>
                                </CardHeader>
                                <CardContent className="space-y-4">
                                    {cpar.root_cause && (
                                        <div>
                                            <h4 className="mb-2 font-semibold text-sm">
                                                Root Cause Analysis
                                            </h4>
                                            <p className="whitespace-pre-wrap text-sm text-muted-foreground">
                                                {cpar.root_cause}
                                            </p>
                                        </div>
                                    )}
                                    {cpar.corrective_action && (
                                        <div>
                                            <h4 className="mb-2 font-semibold text-sm">
                                                Corrective Action
                                            </h4>
                                            <p className="whitespace-pre-wrap text-sm text-muted-foreground">
                                                {cpar.corrective_action}
                                            </p>
                                        </div>
                                    )}
                                    {cpar.preventive_action && (
                                        <div>
                                            <h4 className="mb-2 font-semibold text-sm">
                                                Preventive Action
                                            </h4>
                                            <p className="whitespace-pre-wrap text-sm text-muted-foreground">
                                                {cpar.preventive_action}
                                            </p>
                                        </div>
                                    )}
                                </CardContent>
                            </Card>
                        )}

                        {/* Attachments */}
                        {cpar.attachments && cpar.attachments.length > 0 && (
                            <Card>
                                <CardHeader>
                                    <CardTitle className="flex items-center gap-2">
                                        <Paperclip className="size-5" />
                                        Lampiran ({cpar.attachments.length})
                                    </CardTitle>
                                </CardHeader>
                                <CardContent>
                                    <div className="space-y-2">
                                        {cpar.attachments.map((attachment) => (
                                            <div
                                                key={attachment.id}
                                                className="flex items-center justify-between rounded-lg border p-3 hover:bg-accent"
                                            >
                                                <div className="flex items-center gap-3">
                                                    <FileText className="size-5 text-muted-foreground" />
                                                    <div>
                                                        <p className="text-sm font-medium">
                                                            {attachment.file_name}
                                                        </p>
                                                        <p className="text-xs text-muted-foreground">
                                                            {formatFileSize(
                                                                attachment.file_size,
                                                            )}{' '}
                                                            • Diupload{' '}
                                                            {formatDate(
                                                                attachment.created_at,
                                                            )}
                                                        </p>
                                                    </div>
                                                </div>
                                                <a
                                                    href={`/storage/${attachment.file_path}`}
                                                    download={
                                                        attachment.file_name
                                                    }
                                                    target="_blank"
                                                    rel="noopener noreferrer"
                                                >
                                                    <Button
                                                        variant="ghost"
                                                        size="icon"
                                                    >
                                                        <Download className="size-4" />
                                                    </Button>
                                                </a>
                                            </div>
                                        ))}
                                    </div>
                                </CardContent>
                            </Card>
                        )}
                    </div>

                    {/* Right Column - Sidebar Information */}
                    <div className="space-y-6">
                        {/* Details Card */}
                        <Card>
                            <CardHeader>
                                <CardTitle>Detail CPAR</CardTitle>
                            </CardHeader>
                            <CardContent className="space-y-4">
                                <div className="space-y-2">
                                    <p className="text-sm text-muted-foreground">
                                        Kategori
                                    </p>
                                    <p className="font-medium text-sm">
                                        {cpar.category.name}
                                    </p>
                                </div>

                                <div className="space-y-2">
                                    <p className="text-sm text-muted-foreground">
                                        Departemen
                                    </p>
                                    <p className="font-medium text-sm">
                                        {cpar.department.name}
                                    </p>
                                </div>

                                <div className="space-y-2">
                                    <p className="text-sm text-muted-foreground">
                                        Tingkat Urgensi
                                    </p>
                                    <p
                                        className={`font-medium text-sm ${urgencyColor(cpar.urgency)}`}
                                    >
                                        {urgencyLabel(cpar.urgency)}
                                    </p>
                                </div>

                                {cpar.target_date && (
                                    <div className="space-y-2">
                                        <p className="text-sm text-muted-foreground">
                                            <Calendar className="mr-1 inline size-3" />
                                            Target Selesai
                                        </p>
                                        <p className="font-medium text-sm">
                                            {new Date(
                                                cpar.target_date,
                                            ).toLocaleDateString('id-ID')}
                                        </p>
                                    </div>
                                )}

                                {cpar.completed_at && (
                                    <div className="space-y-2">
                                        <p className="text-sm text-muted-foreground">
                                            <Calendar className="mr-1 inline size-3" />
                                            Tanggal Selesai
                                        </p>
                                        <p className="font-medium text-sm">
                                            {new Date(
                                                cpar.completed_at,
                                            ).toLocaleDateString('id-ID')}
                                        </p>
                                    </div>
                                )}
                            </CardContent>
                        </Card>

                        {/* Reporter Card */}
                        <Card>
                            <CardHeader>
                                <CardTitle>Pelapor</CardTitle>
                            </CardHeader>
                            <CardContent className="space-y-3">
                                <div className="flex items-center gap-3">
                                    <User className="size-4 text-muted-foreground" />
                                    <div>
                                        <p className="font-medium text-sm">
                                            {cpar.reporter.name}
                                        </p>
                                    </div>
                                </div>
                                <div className="flex items-center gap-3">
                                    <Mail className="size-4 text-muted-foreground" />
                                    <div>
                                        <p className="text-sm text-muted-foreground">
                                            {cpar.reporter.email}
                                        </p>
                                    </div>
                                </div>
                            </CardContent>
                        </Card>

                        {/* Assigned To Card */}
                        {cpar.assignedUser && (
                            <Card>
                                <CardHeader>
                                    <CardTitle>Ditugaskan Kepada</CardTitle>
                                </CardHeader>
                                <CardContent>
                                    <div className="flex items-center gap-3">
                                        <User className="size-4 text-muted-foreground" />
                                        <div>
                                            <p className="font-medium text-sm">
                                                {cpar.assignedUser.name}
                                            </p>
                                        </div>
                                    </div>
                                </CardContent>
                            </Card>
                        )}
                    </div>
                </div>
            </div>
        </AppLayout>
    );
}
