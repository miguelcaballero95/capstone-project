import { FormSection } from '@/components/shared/form-section';
import { Button } from '@/components/ui/button';
import { Field, FieldLabel } from '@/components/ui/field';
import { Input } from '@/components/ui/input';
import { Textarea } from '@/components/ui/textarea';
import { LayoutGrid, Pencil, Plus, Store, Trash2 } from 'lucide-react';
import { Fragment, useState, type KeyboardEvent } from 'react';

type PersistedStand = {
    id: number;
    label: string;
    size?: string;
    description?: string;
};

// `key` is a client-only identifier; `id` exists only for stands already saved in the DB.
type Stand = Omit<PersistedStand, 'id'> & { key: number; id?: number };

const emptyStand = { label: '', size: '', description: '' };

interface Props {
    initialStands?: PersistedStand[];
    errors: any;
}

export const EventStands = ({ errors, initialStands = [] }: Props) => {
    const [stands, setStands] = useState<Stand[]>(
        initialStands.map((stand) => ({ ...stand, key: stand.id })),
    );
    const [draft, setDraft] = useState(emptyStand);
    const [editingId, setEditingId] = useState<number | null>(null);

    const resetDraft = () => {
        setDraft(emptyStand);
        setEditingId(null);
    };

    const saveStand = () => {
        if (!draft.label.trim()) return;

        if (editingId === null) {
            setStands([...stands, { key: Date.now(), ...draft }]);
        } else {
            setStands(
                stands.map((stand) =>
                    stand.key === editingId ? { ...stand, ...draft } : stand,
                ),
            );
        }

        resetDraft();
    };

    const editStand = (stand: Stand) => {
        setDraft({
            label: stand.label,
            size: stand.size ?? '',
            description: stand.description ?? '',
        });
        setEditingId(stand.key);
    };

    const removeStand = (key: number) => {
        setStands(stands.filter((stand) => stand.key !== key));
        if (editingId === key) resetDraft();
    };

    const handleStandKeyDown = (event: KeyboardEvent<HTMLInputElement>) => {
        if (event.key === 'Enter') {
            event.preventDefault();
            saveStand();
        }
    };

    return (
        <FormSection
            icon={<LayoutGrid size={20} />}
            title="Stands"
            description="The spaces vendors can book at your event."
        >
            <div className="space-y-4 rounded-xl border border-slate-200 bg-slate-50 p-4">
                <div className="grid gap-4 sm:grid-cols-2">
                    <Field>
                        <FieldLabel htmlFor="standLabel">
                            Stand label
                        </FieldLabel>
                        <Input
                            id="standLabel"
                            placeholder="A1"
                            className="bg-white"
                            value={draft.label}
                            onChange={(e) =>
                                setDraft({
                                    ...draft,
                                    label: e.target.value,
                                })
                            }
                            onKeyDown={handleStandKeyDown}
                        />
                    </Field>
                    <Field>
                        <FieldLabel htmlFor="standSize">Stand size</FieldLabel>
                        <Input
                            id="standSize"
                            placeholder="10 x 10 ft"
                            className="bg-white"
                            value={draft.size}
                            onChange={(e) =>
                                setDraft({
                                    ...draft,
                                    size: e.target.value,
                                })
                            }
                            onKeyDown={handleStandKeyDown}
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
                        onChange={(e) =>
                            setDraft({
                                ...draft,
                                description: e.target.value,
                            })
                        }
                    />
                </Field>
                <div className="flex justify-end gap-2">
                    <Button
                        type="button"
                        onClick={saveStand}
                        disabled={!draft.label.trim()}
                    >
                        {editingId === null ? (
                            <>
                                <Plus data-icon="inline-start" />
                                Add stand
                            </>
                        ) : (
                            'Update stand'
                        )}
                    </Button>
                </div>
            </div>

            {stands.length === 0 ? (
                <div className="flex flex-col items-center gap-2 rounded-xl border-2 border-dashed border-slate-200 px-6 py-10 text-center text-slate-500">
                    <Store size={24} />
                    <p className="text-sm font-semibold">No stands yet</p>
                    <p className="text-xs text-slate-400">
                        Stands you add will appear here.
                    </p>
                </div>
            ) : (
                <div className="overflow-x-auto rounded-xl border border-slate-200">
                    <table className="w-full text-left text-sm">
                        <thead className="bg-slate-50 text-xs font-semibold tracking-wide text-slate-500 uppercase">
                            <tr>
                                <th className="px-4 py-3">Label</th>
                                <th className="px-4 py-3">Size</th>
                                <th className="px-4 py-3">Description</th>
                                <th className="px-4 py-3 text-right">
                                    <span className="sr-only">Actions</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody className="divide-y divide-slate-200">
                            {stands.map((stand, index) => (
                                <Fragment key={stand.key}>
                                    <tr
                                        data-editing={stand.key === editingId}
                                        className="data-[editing=true]:bg-blue-50"
                                    >
                                        <td className="px-4 py-3 font-semibold">
                                            {stand.label}
                                        </td>
                                        <td className="px-4 py-3 text-slate-600">
                                            {stand.size || '—'}
                                        </td>
                                        <td className="px-4 py-3 text-slate-600">
                                            {stand.description || '—'}
                                        </td>
                                        <td className="px-4 py-3">
                                            <div className="flex justify-end gap-1">
                                                <Button
                                                    type="button"
                                                    variant="ghost"
                                                    size="icon-sm"
                                                    aria-label={`Edit stand ${stand.label}`}
                                                    onClick={() =>
                                                        editStand(stand)
                                                    }
                                                >
                                                    <Pencil />
                                                </Button>
                                                <Button
                                                    type="button"
                                                    variant="ghost"
                                                    size="icon-sm"
                                                    aria-label={`Delete stand ${stand.label}`}
                                                    className="hover:bg-destructive/10 hover:text-destructive"
                                                    onClick={() =>
                                                        removeStand(stand.key)
                                                    }
                                                >
                                                    <Trash2 />
                                                </Button>
                                            </div>
                                            {stand.id !== undefined && (
                                                <input
                                                    type="hidden"
                                                    name={`stands[${index}][id]`}
                                                    value={stand.id}
                                                />
                                            )}
                                            <input
                                                type="hidden"
                                                name={`stands[${index}][label]`}
                                                value={stand.label}
                                            />
                                            <input
                                                type="hidden"
                                                name={`stands[${index}][size]`}
                                                value={stand.size}
                                            />
                                            <input
                                                type="hidden"
                                                name={`stands[${index}][description]`}
                                                value={stand.description}
                                            />
                                        </td>
                                    </tr>
                                    {errors && (
                                        <tr>
                                            <td
                                                colSpan={5}
                                                className="text-destructive px-4 py-3 text-sm"
                                            >
                                                <p>
                                                    {
                                                        errors[
                                                            `stands.${index}.label`
                                                        ]
                                                    }
                                                </p>
                                                <p>
                                                    {
                                                        errors[
                                                            `stands.${index}.size`
                                                        ]
                                                    }
                                                </p>
                                                <p>
                                                    {
                                                        errors[
                                                            `stands.${index}.description`
                                                        ]
                                                    }
                                                </p>
                                            </td>
                                        </tr>
                                    )}
                                </Fragment>
                            ))}
                        </tbody>
                    </table>
                </div>
            )}
        </FormSection>
    );
};
