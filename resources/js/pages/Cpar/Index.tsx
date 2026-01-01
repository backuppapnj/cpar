import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table';
import AppLayout from '@/layouts/app-layout';
import {
    type BreadcrumbItem,
    type Cpar,
    type CparStatus,
    type PaginatedData,
} from '@/types';
import {
    type ColumnDef,
    flexRender,
    getCoreRowModel,
    useReactTable,
} from '@tanstack/react-table';
import { Head, router } from '@inertiajs/react';
import { ChevronLeft, ChevronRight, Eye, Plus } from 'lucide-react';
import { useMemo, useState } from 'react';

interface Props {
    cpars: PaginatedData<Cpar>;
    filters: {
        search?: string;
        status?: CparStatus;
        category_id?: number;
        department_id?: number;
        urgency_level?: string;
        my_cpars?: boolean;
        assigned_to_me?: boolean;
    };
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
];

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

export default function CparIndex({ cpars, filters }: Props) {
    const [search, setSearch] = useState(filters.search || '');
    const [statusFilter, setStatusFilter] = useState(filters.status || 'all');

    const columns = useMemo<ColumnDef<Cpar>[]>(
        () => [
            {
                accessorKey: 'ticket_number',
                header: 'Ticket Number',
                cell: ({ row }) => (
                    <div className="font-mono text-sm">
                        {row.original.ticket_number}
                    </div>
                ),
            },
            {
                accessorKey: 'title',
                header: 'Judul',
                cell: ({ row }) => (
                    <div className="max-w-[300px] truncate">
                        {row.original.title}
                    </div>
                ),
            },
            {
                accessorKey: 'status',
                header: 'Status',
                cell: ({ row }) => (
                    <Badge variant={statusBadgeVariant(row.original.status)}>
                        {statusLabel(row.original.status)}
                    </Badge>
                ),
            },
            {
                accessorKey: 'category',
                header: 'Kategori',
                cell: ({ row }) => (
                    <span className="text-sm">
                        {row.original.category?.name || '-'}
                    </span>
                ),
            },
            {
                accessorKey: 'department',
                header: 'Departemen',
                cell: ({ row }) => (
                    <span className="text-sm">
                        {row.original.department?.name || '-'}
                    </span>
                ),
            },
            {
                accessorKey: 'created_at',
                header: 'Tanggal',
                cell: ({ row }) => (
                    <span className="text-sm">
                        {new Date(
                            row.original.created_at,
                        ).toLocaleDateString('id-ID')}
                    </span>
                ),
            },
            {
                id: 'actions',
                header: 'Aksi',
                cell: ({ row }) => (
                    <Button
                        variant="ghost"
                        size="sm"
                        onClick={() =>
                            router.visit(`/cpar/${row.original.id}`)
                        }
                    >
                        <Eye className="size-4" />
                    </Button>
                ),
            },
        ],
        [],
    );

    const table = useReactTable({
        data: cpars.data,
        columns,
        getCoreRowModel: getCoreRowModel(),
        manualPagination: true,
        pageCount: cpars.last_page,
    });

    const handleSearch = (value: string) => {
        setSearch(value);
        router.visit('/cpar', {
            data: { ...filters, search: value || undefined },
            preserveState: true,
            preserveScroll: true,
        });
    };

    const handleStatusFilter = (value: string) => {
        setStatusFilter(value);
        router.visit('/cpar', {
            data: {
                ...filters,
                status: value === 'all' ? undefined : value,
            },
            preserveState: true,
            preserveScroll: true,
        });
    };

    const handlePageChange = (page: number) => {
        router.visit('/cpar', {
            data: { ...filters, page },
            preserveState: true,
            preserveScroll: true,
        });
    };

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Daftar CPAR" />
            <div className="flex h-full flex-1 flex-col gap-4 p-4">
                <div className="flex items-center justify-between">
                    <div>
                        <h1 className="text-2xl font-bold">Daftar CPAR</h1>
                        <p className="text-muted-foreground">
                            Kelola Corrective and Preventive Action Request
                        </p>
                    </div>
                    <Button onClick={() => router.visit('/cpar/create')}>
                        <Plus className="mr-2 size-4" />
                        Buat CPAR Baru
                    </Button>
                </div>

                {/* Filters */}
                <div className="flex gap-4">
                    <Input
                        placeholder="Cari ticket number atau deskripsi..."
                        value={search}
                        onChange={(e) => handleSearch(e.target.value)}
                        className="max-w-sm"
                    />
                    <Select value={statusFilter} onValueChange={handleStatusFilter}>
                        <SelectTrigger className="w-[180px]">
                            <SelectValue placeholder="Filter Status" />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem value="all">Semua Status</SelectItem>
                            <SelectItem value="draft">Draft</SelectItem>
                            <SelectItem value="submitted">Submitted</SelectItem>
                            <SelectItem value="reviewing">Reviewing</SelectItem>
                            <SelectItem value="investigating">
                                Investigating
                            </SelectItem>
                            <SelectItem value="verifying">Verifying</SelectItem>
                            <SelectItem value="approved">Approved</SelectItem>
                            <SelectItem value="closed">Closed</SelectItem>
                            <SelectItem value="rejected">Rejected</SelectItem>
                        </SelectContent>
                    </Select>
                </div>

                {/* Table */}
                <div className="rounded-lg border bg-card">
                    <Table>
                        <TableHeader>
                            {table.getHeaderGroups().map((headerGroup) => (
                                <TableRow key={headerGroup.id}>
                                    {headerGroup.headers.map((header) => (
                                        <TableHead key={header.id}>
                                            {header.isPlaceholder
                                                ? null
                                                : flexRender(
                                                      header.column.columnDef
                                                          .header,
                                                      header.getContext(),
                                                  )}
                                        </TableHead>
                                    ))}
                                </TableRow>
                            ))}
                        </TableHeader>
                        <TableBody>
                            {table.getRowModel().rows.length === 0 ? (
                                <TableRow>
                                    <TableCell
                                        colSpan={columns.length}
                                        className="h-24 text-center"
                                    >
                                        Tidak ada data CPAR.
                                    </TableCell>
                                </TableRow>
                            ) : (
                                table.getRowModel().rows.map((row) => (
                                    <TableRow key={row.id}>
                                        {row.getVisibleCells().map((cell) => (
                                            <TableCell key={cell.id}>
                                                {flexRender(
                                                    cell.column.columnDef.cell,
                                                    cell.getContext(),
                                                )}
                                            </TableCell>
                                        ))}
                                    </TableRow>
                                ))
                            )}
                        </TableBody>
                    </Table>
                </div>

                {/* Pagination */}
                <div className="flex items-center justify-between">
                    <div className="text-sm text-muted-foreground">
                        Menampilkan {cpars.meta.from || 0} -{' '}
                        {cpars.meta.to || 0} dari {cpars.meta.total} data
                    </div>
                    <div className="flex gap-2">
                        <Button
                            variant="outline"
                            size="sm"
                            onClick={() =>
                                handlePageChange(cpars.meta.current_page - 1)
                            }
                            disabled={cpars.meta.current_page === 1}
                        >
                            <ChevronLeft className="size-4" />
                            Previous
                        </Button>
                        <div className="flex items-center gap-1">
                            <span className="text-sm">
                                Halaman {cpars.meta.current_page} dari{' '}
                                {cpars.meta.last_page}
                            </span>
                        </div>
                        <Button
                            variant="outline"
                            size="sm"
                            onClick={() =>
                                handlePageChange(cpars.meta.current_page + 1)
                            }
                            disabled={
                                cpars.meta.current_page === cpars.meta.last_page
                            }
                        >
                            Next
                            <ChevronRight className="size-4" />
                        </Button>
                    </div>
                </div>
            </div>
        </AppLayout>
    );
}
