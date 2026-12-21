import { Link } from '@inertiajs/react';
import { Scissors, ShieldCheck } from 'lucide-react';

export default function SiteFooter({ appName = 'Fastprune', routes = {} }) {
    return (
        <footer className="border-t border-[var(--fp-border)] bg-[var(--fp-surface)]">
            <div className="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
                <div className="grid gap-10 md:grid-cols-4">
                    <div className="md:col-span-2">
                        <Link href={routes.home || '/'} className="inline-flex items-center gap-2 font-display text-lg font-bold">
                            <span className="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-600 text-white">
                                <Scissors className="h-4 w-4" aria-hidden="true" />
                            </span>
                            <span>{appName}</span>
                        </Link>
                        <p className="mt-3 max-w-md text-sm leading-relaxed text-[var(--fp-text-muted)]">
                            Fast, free, privacy-first file compression for images, PDFs, ZIP archives, and web code. No registration required.
                        </p>
                        <div className="mt-4 inline-flex items-center gap-2 rounded-full border border-[var(--fp-border)] bg-[var(--fp-surface-muted)] px-3 py-1 text-xs font-medium text-[var(--fp-text-muted)]">
                            <ShieldCheck className="h-3.5 w-3.5 text-[var(--fp-accent)]" aria-hidden="true" />
                            <span>Files auto-deleted after 24 hours</span>
                        </div>
                    </div>

                    <div>
                        <h4 className="font-display text-sm font-semibold uppercase tracking-wider">Tools</h4>
                        <ul className="mt-3 space-y-2 text-sm text-[var(--fp-text-muted)]">
                            <li><a href={routes.image || '/image'} className="hover:text-[var(--fp-accent)]">Image Compressor</a></li>
                            <li><a href={routes.pdf || '/pdf'} className="hover:text-[var(--fp-accent)]">PDF Optimizer</a></li>
                            <li><a href={routes.zip || '/zip'} className="hover:text-[var(--fp-accent)]">ZIP Compressor</a></li>
                            <li><a href={routes.minify || '/minify'} className="hover:text-[var(--fp-accent)]">JS/CSS Minifier</a></li>
                        </ul>
                    </div>

                    <div>
                        <h4 className="font-display text-sm font-semibold uppercase tracking-wider">Company &amp; Legal</h4>
                        <ul className="mt-3 space-y-2 text-sm text-[var(--fp-text-muted)]">
                            <li><Link href={routes.about || '/about'} className="hover:text-[var(--fp-accent)]">About</Link></li>
                            <li><Link href={routes.contact || '/contact'} className="hover:text-[var(--fp-accent)]">Contact</Link></li>
                            <li><Link href={routes.privacy || '/privacy'} className="hover:text-[var(--fp-accent)]">Privacy Policy</Link></li>
                            <li><Link href={routes.terms || '/terms'} className="hover:text-[var(--fp-accent)]">Terms of Service</Link></li>
                            <li><Link href={routes.cookies || '/cookies'} className="hover:text-[var(--fp-accent)]">Cookie Policy</Link></li>
                            <li><Link href={routes.refund || '/refund'} className="hover:text-[var(--fp-accent)]">Refund Policy</Link></li>
                        </ul>
                    </div>
                </div>

                <div className="mt-10 border-t border-[var(--fp-border)] pt-6 text-center text-xs text-[var(--fp-text-muted)] sm:text-left">
                    &copy; {new Date().getFullYear()} <strong className="font-semibold text-[var(--fp-text)]">{appName}</strong>. All rights reserved.
                </div>
            </div>
        </footer>
    );
}