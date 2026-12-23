import { Button } from '@/components/ui/button';
import type { Stand } from '@/hooks/use-stands';
import { Pencil, Store, Trash2 } from 'lucide-react';
import { Fragment } from 'react';

interface Props {
    stands: Stand[];
    errors: Record<string, string>;
    onEdit: (stand: Stand) => void;
    onRemove: (key: number) => void;
}

export const StandsTable = ({ stands, errors, onEdit, onRemove }: Props) => {
    if (stands.length === 0) {
        return (
            <div className="text-muted-foreground flex flex-col items-center gap-2 rounded-xl border-2 border-dashed px-6 py-10 text-center">
                <Store size={24} />
                <p className="text-sm font-semibold">No stands yet</p>
                <p className="text-xs">Stands you add will appear here.</p>
            </div>
        );
    }

    return (
        <div className="overflow-x-auto rounded-lg border">
            <table className="w-full text-left text-sm">
                <thead className="bg-muted text-muted-foreground font-semibold">
                    <tr>
                        <th className="px-4 py-3">Label</th>
                        <th className="px-4 py-3">Size</th>
                        <th className="px-4 py-3">Description</th>
                        <th className="px-4 py-3 text-right">
                            <span className="sr-only">Actions</span>
                        </th>
                    </tr>
                </thead>
                <tbody className="divide-border divide-y">
                    {stands.map((stand, index) => {
                        const fieldErrors = (
                            ['label', 'size', 'description'] as const
                        )
                            .map(
                                (field) =>
                                    [
                                        field,
                                        errors[`stands.${index}.${field}`],
                                    ] as const,
                            )
                            .filter(([, message]) => Boolean(message));

                        return (
                            <Fragment key={stand.key}>
                                <tr>
                                    <td className="px-4 py-3 font-semibold">
                                        {stand.label}
                                    </td>
                                    <td className="text-muted-foreground px-4 py-3">
                                        {stand.size || '—'}
                                    </td>
                                    <td className="text-muted-foreground px-4 py-3">
                                        {stand.description || '—'}
                                    </td>
                                    <td className="px-4 py-3">
                                        <div className="flex justify-end gap-1">
                                            <Button
                                                type="button"
                                                variant="ghost"
                                                size="icon-sm"
                                                aria-label={`Edit stand ${stand.label}`}
                                                onClick={() => onEdit(stand)}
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
                                                    onRemove(stand.key)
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
                                {fieldErrors.length > 0 && (
                                    <tr>
                                        <td
                                            colSpan={4}
                                            className="text-destructive px-4 py-3 text-sm"
                                        >
                                            {fieldErrors.map(
                                                ([field, message]) => (
                                                    <p key={field}>{message}</p>
                                                ),
                                            )}
                                        </td>
                                    </tr>
                                )}
                            </Fragment>
                        );
                    })}
                </tbody>
            </table>
        </div>
    );
};
