import type { ComponentProps, ReactNode } from 'react';

import { Button } from '@/components/ui/button';
import { Spinner } from '@/components/ui/spinner';

type SubmitButtonProps = ComponentProps<typeof Button> & {
    processing?: boolean;
    processingLabel?: string;
    children: ReactNode;
};

export function SubmitButton({
    processing = false,
    processingLabel = 'Saving...',
    children,
    disabled,
    ...props
}: SubmitButtonProps) {
    return (
        <Button type="submit" disabled={processing || disabled} {...props}>
            {processing && <Spinner />}
            {processing ? processingLabel : children}
        </Button>
    );
}
