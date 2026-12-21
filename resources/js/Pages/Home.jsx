import { usePage } from '@inertiajs/react';
import FaqAccordion from '../Components/FaqAccordion';
import FormatExplorer from '../Components/FormatExplorer';
import HeroSection from '../Components/HeroSection';
import ToolsGrid from '../Components/ToolsGrid';
import { FinalCtaSection, UseCasesSection } from '../Components/UseCasesAndCta';
import { PrivacySection, WorkflowSection } from '../Components/WorkflowAndPrivacy';
import { FAQ_ITEMS } from '../data/landingData';
import DefaultLayout from './Layouts/Default';

export default function Home({ meta = {} }) {
    const page = usePage();
    const appName = page?.props?.app?.name || 'Fastprune';
    const routes = page?.props?.routes || {};

    return (
        <DefaultLayout
            title={meta.title || `${appName} - Fast & Free File Compression Online`}
            description={meta.metaDescription}
        >
            <HeroSection routes={routes} />
            <ToolsGrid routes={routes} />
            <WorkflowSection />
            <FormatExplorer routes={routes} />
            <PrivacySection routes={routes} />
            <UseCasesSection appName={appName} routes={routes} />

            <section id="faq" className="border-t border-[var(--fp-border)] bg-[var(--fp-surface)] py-20 sm:py-24">
                <div className="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
                    <div className="mb-10 text-center">
                        <p className="font-mono text-xs font-semibold uppercase tracking-widest text-[var(--fp-accent)]">FAQ</p>
                        <h2 className="mt-2 font-display text-3xl font-bold tracking-tight sm:text-4xl">
                            Frequently Asked Questions
                        </h2>
                    </div>
                    <FaqAccordion items={FAQ_ITEMS} />
                </div>
            </section>

            <FinalCtaSection appName={appName} routes={routes} />
        </DefaultLayout>
    );
}