import { Form, Head } from '@inertiajs/react';
import { Power, PowerOff, Save, Search } from 'lucide-react';
import { EmptyState } from '@/components/medtrack/empty-state';
import { StatusBadge } from '@/components/medtrack/status-badge';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import admin from '@/routes/admin';

type User = {
    id: number;
    name: string;
    email: string;
    role: 'admin' | 'doctor' | 'patient' | 'clinic_staff';
    is_active: boolean;
    disabled_reason: string | null;
    doctor_profile: { specialty: string; verification_status: string } | null;
    patient_profile: { date_of_birth: string | null } | null;
};

type Props = {
    users: User[];
    filters: { search: string };
};

const roles = ['admin', 'doctor', 'patient', 'clinic_staff'] as const;

export default function AdminUsers({ users, filters }: Props) {
    return (
        <>
            <Head title="Users" />
            <div className="flex flex-col gap-5 p-4">
                <div className="flex flex-col justify-between gap-3 md:flex-row md:items-end">
                    <div>
                        <h1 className="text-2xl font-semibold">Users</h1>
                        <p className="text-sm text-muted-foreground">
                            Manage account roles and active access.
                        </p>
                    </div>
                    <Form
                        {...admin.users.index.form()}
                        className="flex w-full gap-2 md:max-w-md"
                    >
                        <Input
                            name="search"
                            defaultValue={filters.search}
                            placeholder="Search users"
                        />
                        <Button type="submit" variant="outline">
                            <Search />
                            Search
                        </Button>
                    </Form>
                </div>

                {users.length === 0 ? (
                    <EmptyState title="No users matched that search." />
                ) : (
                    <div className="overflow-x-auto rounded-lg border">
                        <table className="w-full min-w-[960px] text-left text-sm">
                            <thead className="bg-muted/50 text-muted-foreground">
                                <tr>
                                    <th className="px-4 py-3 font-medium">
                                        User
                                    </th>
                                    <th className="px-4 py-3 font-medium">
                                        Role
                                    </th>
                                    <th className="px-4 py-3 font-medium">
                                        Profile
                                    </th>
                                    <th className="px-4 py-3 font-medium">
                                        Status
                                    </th>
                                    <th className="px-4 py-3 font-medium">
                                        Update
                                    </th>
                                    <th className="px-4 py-3 font-medium">
                                        Access
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                {users.map((user) => (
                                    <tr key={user.id} className="border-t">
                                        <td className="px-4 py-3 align-top">
                                            <div className="font-medium">
                                                {user.name}
                                            </div>
                                            <div className="text-muted-foreground">
                                                {user.email}
                                            </div>
                                        </td>
                                        <td className="px-4 py-3 align-top">
                                            <StatusBadge status={user.role} />
                                        </td>
                                        <td className="px-4 py-3 align-top">
                                            {user.doctor_profile ? (
                                                <div>
                                                    <div>
                                                        {
                                                            user.doctor_profile
                                                                .specialty
                                                        }
                                                    </div>
                                                    <StatusBadge
                                                        status={
                                                            user.doctor_profile
                                                                .verification_status
                                                        }
                                                    />
                                                </div>
                                            ) : user.patient_profile ? (
                                                <span>Patient profile</span>
                                            ) : (
                                                <span className="text-muted-foreground">
                                                    No role profile
                                                </span>
                                            )}
                                        </td>
                                        <td className="px-4 py-3 align-top">
                                            <StatusBadge
                                                status={
                                                    user.is_active
                                                        ? 'active'
                                                        : 'disabled'
                                                }
                                            />
                                            {user.disabled_reason && (
                                                <div className="mt-1 max-w-48 text-muted-foreground">
                                                    {user.disabled_reason}
                                                </div>
                                            )}
                                        </td>
                                        <td className="px-4 py-3 align-top">
                                            <Form
                                                {...admin.users.update.form(
                                                    user.id,
                                                )}
                                                className="grid min-w-64 gap-2"
                                            >
                                                <Input
                                                    name="name"
                                                    defaultValue={user.name}
                                                    aria-label="Name"
                                                    required
                                                />
                                                <Input
                                                    name="email"
                                                    type="email"
                                                    defaultValue={user.email}
                                                    aria-label="Email"
                                                    required
                                                />
                                                <select
                                                    name="role"
                                                    defaultValue={user.role}
                                                    aria-label="Role"
                                                    className="h-9 rounded-md border bg-background px-3 text-sm"
                                                >
                                                    {roles.map((role) => (
                                                        <option
                                                            key={role}
                                                            value={role}
                                                        >
                                                            {role.replaceAll(
                                                                '_',
                                                                ' ',
                                                            )}
                                                        </option>
                                                    ))}
                                                </select>
                                                <Button type="submit" size="sm">
                                                    <Save />
                                                    Save
                                                </Button>
                                            </Form>
                                        </td>
                                        <td className="px-4 py-3 align-top">
                                            <Form
                                                {...admin.users.status.form(
                                                    user.id,
                                                )}
                                                className="grid min-w-56 gap-2"
                                            >
                                                <input
                                                    type="hidden"
                                                    name="is_active"
                                                    value={
                                                        user.is_active
                                                            ? '0'
                                                            : '1'
                                                    }
                                                />
                                                {user.is_active && (
                                                    <div className="grid gap-1">
                                                        <Label
                                                            htmlFor={`reason-${user.id}`}
                                                        >
                                                            Disable reason
                                                        </Label>
                                                        <Input
                                                            id={`reason-${user.id}`}
                                                            name="disabled_reason"
                                                            required
                                                        />
                                                    </div>
                                                )}
                                                <Button
                                                    type="submit"
                                                    variant={
                                                        user.is_active
                                                            ? 'destructive'
                                                            : 'outline'
                                                    }
                                                    size="sm"
                                                >
                                                    {user.is_active ? (
                                                        <PowerOff />
                                                    ) : (
                                                        <Power />
                                                    )}
                                                    {user.is_active
                                                        ? 'Disable'
                                                        : 'Reactivate'}
                                                </Button>
                                            </Form>
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                )}
            </div>
        </>
    );
}

AdminUsers.layout = {
    breadcrumbs: [
        { title: 'Admin', href: admin.dashboard() },
        { title: 'Users', href: admin.users.index() },
    ],
};
