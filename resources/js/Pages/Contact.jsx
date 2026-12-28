import { useForm, usePage } from '@inertiajs/react';
import { CheckCircle2, Mail, Send, ShieldAlert, ShieldCheck } from 'lucide-react';
import DefaultLayout from './Layouts/Default';

const CHANNELS = [
    { icon: Mail, title: 'General' },
    { icon: ShieldCheck, title: 'Security' },
    { icon: ShieldAlert, title: 'Abuse Reports' },
];

export default function Contact({ meta = {} }) {
    const page = usePage();
    const appName = page?.props?.app?.name || 'Fastprune';
    const email = page?.props?.app?.contactEmail || 'support@example.com';
    const routes = page?.props?.routes || {};
    const flashSuccess = page?.props?.flash?.success;

    const { data, setData, post, processing, errors, reset } = useForm({
        name: '',
        email: '',
        subject: '',
        message: '',
        honeypot: '',
    });

    const handleSubmit = (event) => {
        event.preventDefault();
        post(routes.contactSend || '/contact', {
            onSuccess: () => reset('name', 'email', 'subject', 'message'),
        });
    };

    const fieldClass =
        'mt-1.5 w-full rounded-xl border border-[var(--fp-border)] bg-[var(--fp-surface)] px-4 py-2.5 text-sm text-[var(--fp-text)] focus:border-[var(--fp-accent)] focus:outline-none';

    return (
        <DefaultLayout title={meta.title || `Contact Us - ${appName}`} description={meta.metaDescription}>
            <section className="mx-auto max-w-3xl px-4 py-16 sm:px-6 lg:px-8">
                <header className="mb-10 text-center">
                    <h1 className="mt-2 font-display text-4xl font-extrabold tracking-tight">Contact Us</h1>
                    <p className="mt-3 text-base text-[var(--fp-text-muted)]">
                        Have a question or spotted an issue? Send us a message and we&apos;ll get back to you promptly.
                    </p>
                </header>

                {flashSuccess && (
                    <div role="status" className="mb-6 flex items-center gap-3 rounded-xl border border-emerald-500/40 bg-emerald-500/10 px-4 py-3 text-sm font-medium text-[var(--fp-accent)]">
                        <CheckCircle2 className="h-5 w-5 shrink-0" aria-hidden="true" />
                        <span>{flashSuccess}</span>
                    </div>
                )}

                <form
                    onSubmit={handleSubmit}
                    method="post"
                    action={routes.contactSend || '/contact'}
                    className="fp-card space-y-5 rounded-2xl p-6 sm:p-8"
                    toolname="send_contact_message"
                    tooldescription="Send a message to the Fastprune team. Provide a name, email address, subject, and message, then submit the form."
                    noValidate
                >
                    <div className="hidden" aria-hidden="true">
                        <label htmlFor="honeypot">Leave blank</label>
                        <input id="honeypot" name="honeypot" type="text" tabIndex={-1} autoComplete="off" value={data.honeypot} onChange={(e) => setData('honeypot', e.target.value)} />
                    </div>

                    <div className="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label htmlFor="name" className="block text-sm font-medium">Your Name</label>
                            <input id="name" name="name" type="text" required value={data.name} onChange={(e) => setData('name', e.target.value)} className={fieldClass} />
                            {errors.name && <p className="mt-1 text-xs text-red-500">{errors.name}</p>}
                        </div>
                        <div>
                            <label htmlFor="email" className="block text-sm font-medium">Email Address</label>
                            <input id="email" name="email" type="email" required value={data.email} onChange={(e) => setData('email', e.target.value)} className={fieldClass} />
                            {errors.email && <p className="mt-1 text-xs text-red-500">{errors.email}</p>}
                        </div>
                    </div>

                    <div>
                        <label htmlFor="subject" className="block text-sm font-medium">Subject</label>
                        <input id="subject" name="subject" type="text" required value={data.subject} onChange={(e) => setData('subject', e.target.value)} className={fieldClass} />
                        {errors.subject && <p className="mt-1 text-xs text-red-500">{errors.subject}</p>}
                    </div>

                    <div>
                        <label htmlFor="message" className="block text-sm font-medium">Message</label>
                        <textarea id="message" name="message" rows={5} required value={data.message} onChange={(e) => setData('message', e.target.value)} className={fieldClass} />
                        {errors.message && <p className="mt-1 text-xs text-red-500">{errors.message}</p>}
                    </div>

                    <button type="submit" disabled={processing} className="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-600 px-5 py-3 text-sm font-medium text-white hover:bg-emerald-500 disabled:opacity-60 cursor-pointer">
                        <Send className="h-4 w-4" aria-hidden="true" />
                        <span>{processing ? 'Sending...' : 'Send Message'}</span>
                    </button>
                </form>

                <div className="mt-8 grid gap-4 sm:grid-cols-3">
                    {CHANNELS.map(({ icon: Icon, title }) => (
                        <div key={title} className="fp-card rounded-xl p-4 text-center">
                            <Icon className="mx-auto h-5 w-5 text-[var(--fp-accent)]" aria-hidden="true" />
                            <h2 className="mt-2 font-display text-sm font-bold">{title}</h2>
                            <a href={`mailto:${email}`} className="mt-1 block truncate text-xs text-[var(--fp-text-muted)] hover:text-[var(--fp-accent)]">
                                {email}
                            </a>
                        </div>
                    ))}
                </div>
            </section>
        </DefaultLayout>
    );
}