import { Head, usePage } from '@inertiajs/react';
import SiteFooter from '../../Components/SiteFooter';
import SiteHeader from '../../Components/SiteHeader';
import { useTheme } from '../../hooks/useTheme';

export default function DefaultLayout({ title, description, children }) {
    const page = usePage();
    const appName = page?.props?.app?.name || 'Fastprune';
    const routes = page?.props?.routes || {};
    const { isDark, toggleTheme } = useTheme();

    return (
        <div className="flex min-h-screen flex-col bg-[var(--fp-bg)] text-[var(--fp-text)]">
            <Head title={title}>
                {description && <meta name="description" content={description} />}
            </Head>

            <SiteHeader appName={appName} routes={routes} isDark={isDark} onToggleTheme={toggleTheme} />

            <main id="main-content" className="flex-1">
                {children}
            </main>

            <SiteFooter appName={appName} routes={routes} />
        </div>
    );
}