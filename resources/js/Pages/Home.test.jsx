import { render, screen, within } from '@testing-library/react';
import userEvent from '@testing-library/user-event';
import { beforeEach, describe, expect, it, vi } from 'vitest';
import Home from './Home';

vi.mock('@inertiajs/react', () => ({
    Head: ({ children }) => <>{children}</>,
    Link: ({ href, children, ...props }) => (
        <a href={href} {...props}>
            {children}
        </a>
    ),
    usePage: () => ({
        props: {
            app: { name: 'Fastprune', contactEmail: 'support@fastprune.test' },
            routes: {
                home: '/',
                image: '/image',
                pdf: '/pdf',
                zip: '/zip',
                minify: '/minify',
                about: '/about',
                contact: '/contact',
                privacy: '/privacy',
                terms: '/terms',
                cookies: '/cookies',
                refund: '/refund',
            },
        },
    }),
}));

describe('Home Page', () => {
    beforeEach(() => {
        window.localStorage.clear();
        document.documentElement.classList.remove('dark');
    });

    it('renders the redesigned hero headline and primary CTAs pointing to tool routes', () => {
        render(<Home meta={{ title: 'Fastprune - Fast & Free File Compression Online' }} />);

        expect(screen.getByRole('heading', { level: 1 })).toHaveTextContent(/your files\.\s*just lighter\./i);

        const compressImagesLinks = screen.getAllByRole('link', { name: /compress images/i });
        expect(compressImagesLinks.some((link) => link.getAttribute('href') === '/image')).toBe(true);

        const pdfLinks = screen.getAllByRole('link', { name: /optimize pdfs|compress pdfs/i });
        expect(pdfLinks.some((link) => link.getAttribute('href') === '/pdf')).toBe(true);
    });

    it('renders all four compression tools inside the tools grid', () => {
        render(<Home />);

        const grid = screen.getByTestId('tools-grid');
        expect(within(grid).getByText('Image Compressor')).toBeInTheDocument();
        expect(within(grid).getByText('PDF Optimizer')).toBeInTheDocument();
        expect(within(grid).getByText('ZIP Compressor')).toBeInTheDocument();
        expect(within(grid).getByText('JS / CSS Minifier')).toBeInTheDocument();
    });

    it('switches supported formats tabs interactively', async () => {
        const user = userEvent.setup();
        render(<Home />);

        expect(screen.getByText('JPG / JPEG')).toBeInTheDocument();

        await user.click(screen.getByRole('tab', { name: 'Web Code' }));

        expect(screen.getByText('JavaScript (.js)')).toBeInTheDocument();
        expect(screen.getByText('CSS (.css)')).toBeInTheDocument();
    });

    it('toggles dark and light theme from the header theme button', async () => {
        const user = userEvent.setup();
        render(<Home />);

        const toggleButton = screen.getByRole('button', { name: /switch to dark theme/i });
        await user.click(toggleButton);

        expect(document.documentElement.classList.contains('dark')).toBe(true);
        expect(screen.getByRole('button', { name: /switch to light theme/i })).toBeInTheDocument();
    });
});