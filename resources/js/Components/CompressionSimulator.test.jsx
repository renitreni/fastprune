import { fireEvent, render, screen } from '@testing-library/react';
import userEvent from '@testing-library/user-event';
import { describe, expect, it } from 'vitest';
import CompressionSimulator from './CompressionSimulator';

const mockRoutes = {
    image: '/image',
    pdf: '/pdf',
    zip: '/zip',
    minify: '/minify',
};

describe('CompressionSimulator', () => {
    it('renders image preview by default with a direct launch CTA', () => {
        render(<CompressionSimulator routes={mockRoutes} />);

        expect(screen.getByTestId('simulator-filename')).toHaveTextContent('hero-banner-4k.png');
        expect(screen.getByTestId('simulator-launch-cta')).toHaveAttribute('href', '/image');
    });

    it('switches sample file and CTA link when selecting another tool tab', async () => {
        const user = userEvent.setup();
        render(<CompressionSimulator routes={mockRoutes} />);

        await user.click(screen.getByRole('tab', { name: 'PDFs' }));

        expect(screen.getByTestId('simulator-filename')).toHaveTextContent('q4-product-deck.pdf');
        expect(screen.getByTestId('simulator-launch-cta')).toHaveAttribute('href', '/pdf');

        await user.click(screen.getByRole('tab', { name: 'JS & CSS' }));

        expect(screen.getByTestId('simulator-filename')).toHaveTextContent('storefront-bundle.js');
        expect(screen.getByTestId('simulator-launch-cta')).toHaveAttribute('href', '/minify');
    });

    it('updates estimated output size when optimization slider changes', () => {
        render(<CompressionSimulator routes={mockRoutes} />);

        const slider = screen.getByLabelText(/optimization level/i);
        const beforeText = screen.getByTestId('simulator-compressed-size').textContent;

        fireEvent.change(slider, { target: { value: '0' } });

        const afterText = screen.getByTestId('simulator-compressed-size').textContent;
        expect(afterText).not.toBe(beforeText);
    });
});