import { render, screen, within } from '@testing-library/react';
import userEvent from '@testing-library/user-event';
import { describe, expect, it, vi } from 'vitest';
import SiteHeader from './SiteHeader';

vi.mock('@inertiajs/react', () => ({
    Link: ({ href, children, ...props }) => (
        <a href={href} {...props}>
            {children}
        </a>
    ),
    usePage: () => ({ url: '/' }),
}));

const routes = {
    home: '/',
    image: '/image',
    pdf: '/pdf',
    zip: '/zip',
    minify: '/minify',
    about: '/about',
    contact: '/contact',
};

describe('SiteHeader navigation previews', () => {
    it('marks every desktop navigation link as a dialog trigger', () => {
        render(<SiteHeader routes={routes} isDark={false} onToggleTheme={vi.fn()} />);

        const desktopNav = screen.getByRole('navigation', { name: 'Main navigation' });
        const links = within(desktopNav).getAllByRole('link');

        expect(links).toHaveLength(6);
        links.forEach((link) => {
            expect(link).toHaveAttribute('aria-haspopup', 'dialog');
            expect(link).toHaveAttribute('aria-controls', 'fp-nav-dialog');
            expect(link).toHaveAttribute('data-nav-dialog');
        });

        expect(within(desktopNav).getByRole('link', { name: 'JS / CSS' }))
            .toHaveAttribute('data-nav-dialog', 'minify');
    });

    it('wires the mobile navigation to the same dialog triggers', async () => {
        const user = userEvent.setup();
        render(<SiteHeader routes={routes} isDark={false} onToggleTheme={vi.fn()} />);

        await user.click(screen.getByRole('button', { name: 'Toggle navigation menu' }));

        const mobileNav = screen.getByRole('navigation', { name: 'Mobile navigation' });
        expect(within(mobileNav).getByRole('link', { name: 'Contact' }))
            .toHaveAttribute('data-nav-dialog', 'contact');
        expect(within(mobileNav).getByRole('link', { name: 'Contact' }))
            .toHaveAttribute('aria-haspopup', 'dialog');
    });

    it('requests the shared preview dialog without following the link', async () => {
        const user = userEvent.setup();
        const received = vi.fn();
        let documentClickWasPrevented = false;
        const trackClick = (event) => {
            documentClickWasPrevented = event.defaultPrevented;
        };

        window.addEventListener('fp:open-nav-dialog', received);
        document.addEventListener('click', trackClick);
        render(<SiteHeader routes={routes} isDark={false} onToggleTheme={vi.fn()} />);

        const desktopNav = screen.getByRole('navigation', { name: 'Main navigation' });
        const aboutLink = within(desktopNav).getByRole('link', { name: 'About' });
        await user.click(aboutLink);

        expect(received).toHaveBeenCalledTimes(1);
        expect(received.mock.calls[0][0].detail.key).toBe('about');
        expect(received.mock.calls[0][0].detail.trigger).toBe(aboutLink);
        expect(documentClickWasPrevented).toBe(true);

        window.removeEventListener('fp:open-nav-dialog', received);
        document.removeEventListener('click', trackClick);
    });
});
