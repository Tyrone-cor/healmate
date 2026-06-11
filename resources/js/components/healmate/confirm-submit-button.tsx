import type { ComponentProps, ReactNode } from 'react';

import { SubmitButton } from '@/components/healmate/submit-button';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogClose,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
    DialogTrigger,
} from '@/components/ui/dialog';

type ConfirmSubmitButtonProps = ComponentProps<typeof Button> & {
    formId: string;
    title: string;
    description: string;
    confirmLabel: string;
    processing?: boolean;
    processingLabel?: string;
    children: ReactNode;
};

export function ConfirmSubmitButton({
    formId,
    title,
    description,
    confirmLabel,
    processing = false,
    processingLabel,
    children,
    disabled,
    variant = 'destructive',
    ...props
}: ConfirmSubmitButtonProps) {
    return (
        <Dialog>
            <DialogTrigger asChild>
                <Button
                    type="button"
                    disabled={processing || disabled}
                    variant={variant}
                    {...props}
                >
                    {children}
                </Button>
            </DialogTrigger>
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>{title}</DialogTitle>
                    <DialogDescription>{description}</DialogDescription>
                </DialogHeader>
                <DialogFooter>
                    <DialogClose asChild>
                        <Button type="button" variant="secondary">
                            Cancel
                        </Button>
                    </DialogClose>
                    <SubmitButton
                        form={formId}
                        variant={variant}
                        processing={processing}
                        processingLabel={processingLabel ?? confirmLabel}
                    >
                        {confirmLabel}
                    </SubmitButton>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    );
}
