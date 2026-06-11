import { Link, usePage } from '@inertiajs/react';
import {
    Activity,
    BarChart3,
    Bell,
    BookOpen,
    Building2,
    CalendarClock,
    ClipboardList,
    FileClock,
    FolderGit2,
    LayoutGrid,
    Pill,
    Search,
    ShieldCheck,
    Stethoscope,
    UserRound,
    Users,
} from 'lucide-react';
import AppLogo from '@/components/app-logo';
import { NavFooter } from '@/components/nav-footer';
import { NavMain } from '@/components/nav-main';
import { NavUser } from '@/components/nav-user';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import { disclaimer, privacy } from '@/routes';
import admin from '@/routes/admin';
import clinic from '@/routes/clinic';
import doctor from '@/routes/doctor';
import notifications from '@/routes/notifications';
import patient from '@/routes/patient';
import type { Auth, NavItem } from '@/types';

const footerNavItems: NavItem[] = [
    {
        title: 'Privacy',
        href: privacy(),
        icon: BookOpen,
    },
    {
        title: 'Disclaimer',
        href: disclaimer(),
        icon: FolderGit2,
    },
];

export function AppSidebar() {
    const { auth } = usePage<{ auth: Auth }>().props;
    const role = auth.user.role;
    const notificationTitle =
        auth.unread_notifications_count > 0
            ? `Notifications (${auth.unread_notifications_count})`
            : 'Notifications';
    const dashboardHref =
        role === 'admin'
            ? admin.dashboard()
            : role === 'doctor'
              ? doctor.dashboard()
              : role === 'clinic_staff'
                ? clinic.dashboard()
                : patient.dashboard();
    const roleItems: Record<string, NavItem[]> = {
        admin: [
            { title: 'Dashboard', href: admin.dashboard(), icon: LayoutGrid },
            { title: 'Users', href: admin.users.index(), icon: Users },
            {
                title: 'Doctor Verification',
                href: admin.doctorVerifications.index(),
                icon: ShieldCheck,
            },
            { title: 'Clinics', href: admin.clinics.index(), icon: Building2 },
            {
                title: 'Appointments',
                href: admin.appointments.index(),
                icon: CalendarClock,
            },
            {
                title: 'Audit Logs',
                href: admin.auditLogs.index(),
                icon: FileClock,
            },
            { title: 'Reports', href: admin.reports.index(), icon: BarChart3 },
            {
                title: notificationTitle,
                href: notifications.index(),
                icon: Bell,
            },
        ],
        doctor: [
            { title: 'Dashboard', href: doctor.dashboard(), icon: LayoutGrid },
            { title: 'Profile', href: doctor.profile.edit(), icon: UserRound },
            { title: 'Clinics', href: doctor.clinics.index(), icon: Building2 },
            {
                title: 'Appointments',
                href: doctor.appointments.index(),
                icon: CalendarClock,
            },
            {
                title: 'Prescriptions',
                href: doctor.prescriptions.index(),
                icon: ClipboardList,
            },
            {
                title: 'Audit Logs',
                href: doctor.auditLogs.index(),
                icon: FileClock,
            },
            {
                title: notificationTitle,
                href: notifications.index(),
                icon: Bell,
            },
        ],
        patient: [
            { title: 'Dashboard', href: patient.dashboard(), icon: LayoutGrid },
            {
                title: 'Find Doctors',
                href: patient.doctors.index(),
                icon: Search,
            },
            {
                title: 'Clinics',
                href: patient.clinics.index(),
                icon: Building2,
            },
            {
                title: 'Appointments',
                href: patient.appointments.index(),
                icon: CalendarClock,
            },
            {
                title: 'Prescriptions',
                href: patient.prescriptions.index(),
                icon: ClipboardList,
            },
            {
                title: "Today's Medicines",
                href: patient.medicines.today(),
                icon: Pill,
            },
            {
                title: 'Audit Logs',
                href: patient.auditLogs.index(),
                icon: FileClock,
            },
            {
                title: notificationTitle,
                href: notifications.index(),
                icon: Bell,
            },
        ],
        clinic_staff: [
            { title: 'Dashboard', href: clinic.dashboard(), icon: LayoutGrid },
            {
                title: 'Clinic Schedule',
                href: clinic.dashboard(),
                icon: Stethoscope,
            },
            {
                title: 'Activity',
                href: clinic.dashboard(),
                icon: Activity,
            },
            {
                title: notificationTitle,
                href: notifications.index(),
                icon: Bell,
            },
        ],
    };

    return (
        <Sidebar collapsible="icon" variant="inset">
            <SidebarHeader>
                <SidebarMenu>
                    <SidebarMenuItem>
                        <SidebarMenuButton size="lg" asChild>
                            <Link href={dashboardHref} prefetch>
                                <AppLogo />
                            </Link>
                        </SidebarMenuButton>
                    </SidebarMenuItem>
                </SidebarMenu>
            </SidebarHeader>

            <SidebarContent>
                <NavMain items={roleItems[role] ?? roleItems.patient} />
            </SidebarContent>

            <SidebarFooter>
                <NavFooter items={footerNavItems} className="mt-auto" />
                <NavUser />
            </SidebarFooter>
        </Sidebar>
    );
}
