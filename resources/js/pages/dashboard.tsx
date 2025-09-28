import { PlaceholderPattern } from '@/components/ui/placeholder-pattern';
import AppLayout from '@/layouts/app-layout';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/react';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: '/dashboard',
    },
];

export default function Dashboard() {
    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Dashboard" />
            <div className="flex h-full flex-1 flex-col gap-4 rounded-xl p-4 overflow-x-auto">
                <div className="grid auto-rows-min gap-4 md:grid-cols-3">
                    <div className="relative aspect-video overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border">
                        <PlaceholderPattern className="absolute inset-0 size-full stroke-neutral-900/20 dark:stroke-neutral-100/20" />
                    </div>
                    <div className="relative aspect-video overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border">
                        <PlaceholderPattern className="absolute inset-0 size-full stroke-neutral-900/20 dark:stroke-neutral-100/20" />
                    </div>
                    <div className="relative aspect-video overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border">
                        <PlaceholderPattern className="absolute inset-0 size-full stroke-neutral-900/20 dark:stroke-neutral-100/20" />
                    </div>
                </div>
                <div className="relative min-h-[100vh] flex-1 overflow-hidden rounded-xl border border-sidebar-border/70 md:min-h-min dark:border-sidebar-border">
                    <PlaceholderPattern className="absolute inset-0 size-full stroke-neutral-900/20 dark:stroke-neutral-100/20" />
                </div>
            </div>
        </AppLayout>
    );
}
//
// import { useEffect } from 'react';
// import { useNavigate } from 'react-router-dom';
//
// export default function Logout() {
//     const navigate = useNavigate();
//
//     useEffect(() => {
//         const logout = async () => {
//             try {
//                 const response = await fetch('/logout', {
//                     method: 'POST',
//                     headers: {
//                         'Content-Type': 'application/json',
//                         Accept: 'application/json',
//                         Authorization: Bearer ${localStorage.getItem('token')}, // حسب طريقة التخزين عندك
//                     },
//                 });
//
//                 if (!response.ok) {
//                     throw new Error('فشل تسجيل الخروج');
//                 }
//
//                 // حذف التوكن من التخزين المحلي
//                 localStorage.removeItem('token');
//
//                 // إعادة التوجيه لصفحة تسجيل الدخول
//                 navigate('/login');
//             } catch (error) {
//                 console.error('خطأ أثناء تسجيل الخروج:', error);
//                 alert('حدث خطأ أثناء تسجيل الخروج');
//                 navigate('/dashboard'); // أو أي صفحة بديلة
//             }
//         };
//
//         logout();
//     }, [navigate]);
//
//     return (
//         <div className="flex flex-col items-center justify-center h-screen">
//             <h1 className="text-lg font-semibold">جاري تسجيل الخروج...</h1>
//         </div>
//     );

