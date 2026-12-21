import { render, screen } from '@testing-library/react';
import userEvent from '@testing-library/user-event';
import { describe, expect, it } from 'vitest';
import FaqAccordion from './FaqAccordion';

const sampleFaq = [
    { id: 'q1', question: 'First question?', answer: 'First answer content.' },
    { id: 'q2', question: 'Second question?', answer: 'Second answer content.' },
];

describe('FaqAccordion', () => {
    it('opens the first FAQ item by default', () => {
        render(<FaqAccordion items={sampleFaq} />);

        expect(screen.getByText('First answer content.')).toBeInTheDocument();
        expect(screen.queryByText('Second answer content.')).not.toBeInTheDocument();
    });

    it('expands a clicked question and collapses the previous one', async () => {
        const user = userEvent.setup();
        render(<FaqAccordion items={sampleFaq} />);

        const secondButton = screen.getByRole('button', { name: 'Second question?' });
        await user.click(secondButton);

        expect(secondButton).toHaveAttribute('aria-expanded', 'true');
        expect(screen.getByText('Second answer content.')).toBeInTheDocument();
        expect(screen.queryByText('First answer content.')).not.toBeInTheDocument();
    });

    it('allows collapsing an already open item', async () => {
        const user = userEvent.setup();
        render(<FaqAccordion items={sampleFaq} />);

        const firstButton = screen.getByRole('button', { name: 'First question?' });
        await user.click(firstButton);

        expect(firstButton).toHaveAttribute('aria-expanded', 'false');
        expect(screen.queryByText('First answer content.')).not.toBeInTheDocument();
    });
});