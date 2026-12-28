import { Link, usePage } from '@inertiajs/react';
import { Scissors, ShieldCheck } from 'lucide-react';

function profileLabel(url) {
    try {
        return new URL(url).hostname.replace(/^www\./, '');
    } catch {
        return url;
    }
}

export default function SiteFooter({ appName = 'Fastprune', routes = {} }) {
    const page = usePage();
    const app = page?.props?.app || {};
    const contactEmail = app.contactEmail || 'hello@fastprune.com';
    const sameAs = Array.isArray(app.sameAs) ? app.sameAs : [];

    return (
        <footer className="fp-footer">
            <div className="container fp-footer__inner">
                <div className="fp-footer__brand">
                    <Link href={routes.home || '/'} className="fp-brand">
                        <span className="fp-brand__mark">
                            <Scissors className="h-4 w-4" aria-hidden="true" />
                        </span>
                        <span>{appName}</span>
                    </Link>
                    <p>
                        Fast, free, privacy-first file compression for images, PDFs, ZIP archives, and web code. No registration required.
                    </p>
                    <p className="fp-footer__note inline-flex items-center gap-2">
                        <ShieldCheck className="h-3.5 w-3.5 text-[var(--color-accent)]" aria-hidden="true" />
                        <span>Files auto-deleted after 24 hours</span>
                    </p>
                    <p className="fp-footer__contact mt-2 text-sm">
                        <a href={`mailto:${contactEmail}`} className="font-medium text-[var(--fp-accent)] hover:underline">
                            {contactEmail}
                        </a>
                    </p>
                    {sameAs.length > 0 && (
                        <p className="fp-footer__social mt-1 flex flex-wrap gap-3 text-xs">
                            {sameAs.map((url) => (
                                <a
                                    key={url}
                                    href={url}
                                    target="_blank"
                                    rel="me noopener noreferrer"
                                    className="text-[var(--fp-text-muted)] hover:text-[var(--fp-accent)] hover:underline"
                                >
                                    {profileLabel(url)}
                                </a>
                            ))}
                        </p>
                    )}
                </div>

                <div className="fp-footer__cols">
                    <div>
                        <p className="fp-footer__label">Tools</p>
                        <ul>
                            <li><a href={routes.image || '/image'}>Image Compressor</a></li>
                            <li><a href={routes.pdf || '/pdf'}>PDF Optimizer</a></li>
                            <li><a href={routes.zip || '/zip'}>ZIP Compressor</a></li>
                            <li><a href={routes.minify || '/minify'}>JS/CSS Minifier</a></li>
                        </ul>
                    </div>

                    <div>
                        <p className="fp-footer__label">Company &amp; Legal</p>
                        <ul>
                            <li><Link href={routes.about || '/about'}>About</Link></li>
                            <li><Link href={routes.contact || '/contact'}>Contact</Link></li>
                            <li><Link href={routes.privacy || '/privacy'}>Privacy Policy</Link></li>
                            <li><Link href={routes.terms || '/terms'}>Terms of Service</Link></li>
                            <li><Link href={routes.cookies || '/cookies'}>Cookie Policy</Link></li>
                            <li><Link href={routes.refund || '/refund'}>Refund Policy</Link></li>
                        </ul>
                    </div>
                </div>
            </div>

            <div className="container fp-footer__legal">
                &copy; {new Date().getFullYear()} <strong className="font-medium">{appName}</strong>
            </div>
        </footer>
    );
}
