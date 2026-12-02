import { Button } from '@/components/ui/button';
import { Field, FieldLabel } from '@/components/ui/field';
import { Input } from '@/components/ui/input';
import { Textarea } from '@/components/ui/textarea';
import { Plus } from 'lucide-react';
import type { KeyboardEvent } from 'react';
import type { StandDraft } from '../../../../hooks/use-stands';

interface Props {
    draft: StandDraft;
    isEditing: boolean;
    onDraftChange: (field: keyof StandDraft, value: string) => void;
    onSave: () => void;
}

export const StandForm = ({
    draft,
    isEditing,
    onDraftChange,
    onSave,
}: Props) => {
    const handleKeyDown = (event: KeyboardEvent<HTMLInputElement>) => {
        if (event.key === 'Enter') {
            event.preventDefault();
            onSave();
        }
    };

    return (
        <div className="space-y-4 rounded-xl border border-slate-200 bg-slate-50 p-4">
            <div className="grid gap-4 sm:grid-cols-2">
                <Field>
                    <FieldLabel htmlFor="standLabel">Stand label</FieldLabel>
                    <Input
                        id="standLabel"
                        placeholder="A1"
                        className="bg-white"
                        value={draft.label}
                        onChange={(event) =>
                            onDraftChange('label', event.target.value)
                        }
                        onKeyDown={handleKeyDown}
                    />
                </Field>
                <Field>
                    <FieldLabel htmlFor="standSize">Stand size</FieldLabel>
                    <Input
                        id="standSize"
                        placeholder="10 x 10 ft"
                        className="bg-white"
                        value={draft.size}
                        onChange={(event) =>
                            onDraftChange('size', event.target.value)
                        }
                        onKeyDown={handleKeyDown}
                    />
                </Field>
            </div>
            <Field>
                <FieldLabel htmlFor="standDescription">
                    Stand description
                </FieldLabel>
                <Textarea
                    id="standDescription"
                    placeholder="Corner spot near the main entrance, power available"
                    className="bg-white"
                    value={draft.description}
                    onChange={(event) =>
                        onDraftChange('description', event.target.value)
                    }
                />
            </Field>
            <div className="flex justify-end gap-2">
                <Button
                    type="button"
                    onClick={onSave}
                    disabled={!draft.label.trim()}
                >
                    {isEditing ? (
                        'Update stand'
                    ) : (
                        <>
                            <Plus data-icon="inline-start" />
                            Add stand
                        </>
                    )}
                </Button>
            </div>
        </div>
    );
};
