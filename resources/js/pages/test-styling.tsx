import { Button } from "@/components/ui/button";
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from "@/components/ui/card";
import { Input } from "@/components/ui/input";
import { Label } from "@/components/ui/label";
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from "@/components/ui/select";
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from "@/components/ui/table";
import { Badge } from "@/components/ui/badge";
import { Dialog, DialogContent, DialogDescription, DialogHeader, DialogTitle, DialogTrigger } from "@/components/ui/dialog";
import { Form, FormControl, FormDescription, FormField, FormItem, FormLabel, FormMessage } from "@/components/ui/form";
import { Textarea } from "@/components/ui/textarea";
import { Toaster } from "@/components/ui/sonner";
import { toast } from "sonner";
import { zodResolver } from "@hookform/resolvers/zod";
import { useForm } from "react-hook-form";
import { z } from "zod";
import { Head } from "@inertiajs/react";

const formSchema = z.object({
    username: z.string().min(2, {
        message: "Username must be at least 2 characters.",
    }),
    email: z.string().email({
        message: "Please enter a valid email.",
    }),
    category: z.string({
        required_error: "Please select a category.",
    }),
    description: z.string().min(10, {
        message: "Description must be at least 10 characters.",
    }),
});

export default function TestStyling() {
    const form = useForm<z.infer<typeof formSchema>>({
        resolver: zodResolver(formSchema),
        defaultValues: {
            username: "",
            email: "",
            description: "",
        },
    });

    function onSubmit(values: z.infer<typeof formSchema>) {
        console.log(values);
        toast.success("Form submitted successfully!", {
            description: JSON.stringify(values, null, 2),
        });
    }

    return (
        <>
            <Head title="Test Styling" />
            
            <div className="container mx-auto p-8">
                <h1 className="text-4xl font-bold mb-8">Shadcn/ui Components Test</h1>
                
                <Toaster />

                <div className="space-y-8">
                    {/* Buttons */}
                    <Card>
                        <CardHeader>
                            <CardTitle>Buttons</CardTitle>
                            <CardDescription>Various button styles</CardDescription>
                        </CardHeader>
                        <CardContent className="flex flex-wrap gap-4">
                            <Button>Default</Button>
                            <Button variant="secondary">Secondary</Button>
                            <Button variant="destructive">Destructive</Button>
                            <Button variant="outline">Outline</Button>
                            <Button variant="ghost">Ghost</Button>
                            <Button variant="link">Link</Button>
                            <Button size="sm">Small</Button>
                            <Button size="lg">Large</Button>
                            <Button disabled>Disabled</Button>
                        </CardContent>
                    </Card>

                    {/* Badges */}
                    <Card>
                        <CardHeader>
                            <CardTitle>Badges</CardTitle>
                            <CardDescription>Status badges</CardDescription>
                        </CardHeader>
                        <CardContent className="flex flex-wrap gap-4">
                            <Badge>Default</Badge>
                            <Badge variant="secondary">Secondary</Badge>
                            <Badge variant="destructive">Destructive</Badge>
                            <Badge variant="outline">Outline</Badge>
                        </CardContent>
                    </Card>

                    {/* Table */}
                    <Card>
                        <CardHeader>
                            <CardTitle>Table</CardTitle>
                            <CardDescription>Sample data table</CardDescription>
                        </CardHeader>
                        <CardContent>
                            <Table>
                                <TableHeader>
                                    <TableRow>
                                        <TableHead>ID</TableHead>
                                        <TableHead>Name</TableHead>
                                        <TableHead>Department</TableHead>
                                        <TableHead>Status</TableHead>
                                    </TableRow>
                                </TableHeader>
                                <TableBody>
                                    <TableRow>
                                        <TableCell>CPAR/2025/01/001</TableCell>
                                        <TableCell>John Doe</TableCell>
                                        <TableCell>IT</TableCell>
                                        <TableCell>
                                            <Badge>Open</Badge>
                                        </TableCell>
                                    </TableRow>
                                    <TableRow>
                                        <TableCell>CPAR/2025/01/002</TableCell>
                                        <TableCell>Jane Smith</TableCell>
                                        <TableCell>HR</TableCell>
                                        <TableCell>
                                            <Badge variant="secondary">Closed</Badge>
                                        </TableCell>
                                    </TableRow>
                                    <TableRow>
                                        <TableCell>CPAR/2025/01/003</TableCell>
                                        <TableCell>Bob Johnson</TableCell>
                                        <TableCell>Finance</TableCell>
                                        <TableCell>
                                            <Badge variant="destructive">Rejected</Badge>
                                        </TableCell>
                                    </TableRow>
                                </TableBody>
                            </Table>
                        </CardContent>
                    </Card>

                    {/* Form */}
                    <Card>
                        <CardHeader>
                            <CardTitle>Form</CardTitle>
                            <CardDescription>Form with validation</CardDescription>
                        </CardHeader>
                        <CardContent>
                            <Form {...form}>
                                <form onSubmit={form.handleSubmit(onSubmit)} className="space-y-6">
                                    <FormField
                                        control={form.control}
                                        name="username"
                                        render={({ field }) => (
                                            <FormItem>
                                                <FormLabel>Username</FormLabel>
                                                <FormControl>
                                                    <Input placeholder="Enter username" {...field} />
                                                </FormControl>
                                                <FormDescription>
                                                    This is your public display name.
                                                </FormDescription>
                                                <FormMessage />
                                            </FormItem>
                                        )}
                                    />
                                    
                                    <FormField
                                        control={form.control}
                                        name="email"
                                        render={({ field }) => (
                                            <FormItem>
                                                <FormLabel>Email</FormLabel>
                                                <FormControl>
                                                    <Input type="email" placeholder="Enter email" {...field} />
                                                </FormControl>
                                                <FormMessage />
                                            </FormItem>
                                        )}
                                    />
                                    
                                    <FormField
                                        control={form.control}
                                        name="category"
                                        render={({ field }) => (
                                            <FormItem>
                                                <FormLabel>Category</FormLabel>
                                                <Select onValueChange={field.onChange} defaultValue={field.value}>
                                                    <FormControl>
                                                        <SelectTrigger>
                                                            <SelectValue placeholder="Select a category" />
                                                        </SelectTrigger>
                                                    </FormControl>
                                                    <SelectContent>
                                                        <SelectItem value="layanan">Layanan</SelectItem>
                                                        <SelectItem value="sarpras">Sarana & Prasarana</SelectItem>
                                                        <SelectItem value="sdm">SDM</SelectItem>
                                                        <SelectItem value="keuangan">Keuangan</SelectItem>
                                                    </SelectContent>
                                                </Select>
                                                <FormMessage />
                                            </FormItem>
                                        )}
                                    />
                                    
                                    <FormField
                                        control={form.control}
                                        name="description"
                                        render={({ field }) => (
                                            <FormItem>
                                                <FormLabel>Description</FormLabel>
                                                <FormControl>
                                                    <Textarea 
                                                        placeholder="Enter description" 
                                                        className="resize-none" 
                                                        {...field} 
                                                    />
                                                </FormControl>
                                                <FormDescription>
                                                    Describe your issue in detail.
                                                </FormDescription>
                                                <FormMessage />
                                            </FormItem>
                                        )}
                                    />
                                    
                                    <div className="flex gap-4">
                                        <Button type="submit">Submit</Button>
                                        <Button type="button" variant="outline" onClick={() => form.reset()}>
                                            Reset
                                        </Button>
                                    </div>
                                </form>
                            </Form>
                        </CardContent>
                    </Card>

                    {/* Dialog */}
                    <Card>
                        <CardHeader>
                            <CardTitle>Dialog</CardTitle>
                            <CardDescription>Modal dialog example</CardDescription>
                        </CardHeader>
                        <CardContent>
                            <Dialog>
                                <DialogTrigger asChild>
                                    <Button>Open Dialog</Button>
                                </DialogTrigger>
                                <DialogContent>
                                    <DialogHeader>
                                        <DialogTitle>Are you sure?</DialogTitle>
                                        <DialogDescription>
                                            This action cannot be undone. This will permanently delete your data.
                                        </DialogDescription>
                                    </DialogHeader>
                                    <div className="flex justify-end gap-4 mt-4">
                                        <Button variant="outline">Cancel</Button>
                                        <Button variant="destructive">Delete</Button>
                                    </div>
                                </DialogContent>
                            </Dialog>
                        </CardContent>
                    </Card>

                    {/* Toast Demo */}
                    <Card>
                        <CardHeader>
                            <CardTitle>Toast (Sonner)</CardTitle>
                            <CardDescription>Toast notifications</CardDescription>
                        </CardHeader>
                        <CardContent className="flex flex-wrap gap-4">
                            <Button onClick={() => toast.success("Success toast!")}>Success Toast</Button>
                            <Button onClick={() => toast.error("Error toast!")}>Error Toast</Button>
                            <Button onClick={() => toast.info("Info toast!")}>Info Toast</Button>
                            <Button onClick={() => toast.warning("Warning toast!")}>Warning Toast</Button>
                        </CardContent>
                    </Card>
                </div>
            </div>
        </>
    );
}
