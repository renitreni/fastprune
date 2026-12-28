import { usePage } from '@inertiajs/react';
import CompressionSimulator from '../Components/CompressionSimulator';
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
    const sharedFaq = page?.props?.faq;
    const faqItems = Array.isArray(sharedFaq) && sharedFaq.length > 0 ? sharedFaq : FAQ_ITEMS;

    return (
        <DefaultLayout
            title={meta.title || `${appName} - Fast & Free File Compression Online`}
            description={meta.metaDescription}
        >
            <HeroSection routes={routes} />
            <ToolsGrid routes={routes} />

            <article className="fp-section" aria-labelledby="savings-title">
                <div className="container fp-simsheet">
                    <div>
                        <h2 id="savings-title">Savings preview</h2>
                        <p className="fp-lead">Move the slider. The estimate updates.</p>
                    </div>
                    <div>
                        <CompressionSimulator routes={routes} />
                    </div>
                </div>
            </article>

            <WorkflowSection />
            <FormatExplorer routes={routes} />
            <PrivacySection routes={routes} />
            <UseCasesSection appName={appName} routes={routes} />

            <section id="faq" className="fp-section fp-section--wide fp-section--rule">
                <div className="container fp-faq__grid">
                    <div className="fp-faq__head">
                        <h2>Frequently asked questions</h2>
                    </div>
                    <FaqAccordion items={faqItems} />
                </div>
            </section>

            <FinalCtaSection appName={appName} routes={routes} />
        </DefaultLayout>
    );
}
