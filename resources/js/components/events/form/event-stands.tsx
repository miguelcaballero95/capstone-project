import { FormSection } from '@/components/shared/form-section';
import { StandForm } from '@/components/events/form/fields/stand-form';
import { StandsTable } from '@/components/events/form/fields/stands-table';
import { useStands } from '@/components/events/hooks/use-stands';
import type { EventType } from '@/types/event';
import { LayoutGrid } from 'lucide-react';

interface Props {
    initialStands?: EventType['stands'];
    errors: Record<string, string>;
}

export const EventStands = ({ errors, initialStands = [] }: Props) => {
    const {
        stands,
        draft,
        editingKey,
        updateDraft,
        saveStand,
        editStand,
        removeStand,
    } = useStands(initialStands);

    return (
        <FormSection
            icon={<LayoutGrid size={20} />}
            title="Stands"
            description="The spaces vendors can book at your event."
        >
            <StandForm
                draft={draft}
                isEditing={editingKey !== null}
                onDraftChange={updateDraft}
                onSave={saveStand}
            />
            <StandsTable
                stands={stands}
                editingKey={editingKey}
                errors={errors}
                onEdit={editStand}
                onRemove={removeStand}
            />
        </FormSection>
    );
};
