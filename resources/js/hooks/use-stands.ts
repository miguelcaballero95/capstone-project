import { useRef, useState } from 'react';

export type StandDraft = {
    label: string;
    size: string;
    description: string;
};

export type Stand = StandDraft & {
    key: number;
    id?: number;
};

type InitialStand = {
    id: number;
    label: string;
    size?: string;
    description?: string;
};

const createEmptyDraft = (): StandDraft => ({
    label: '',
    size: '',
    description: '',
});

export const useStands = (initialStands: InitialStand[] = []) => {
    const [stands, setStands] = useState<Stand[]>(() =>
        initialStands.map((stand) => ({
            ...stand,
            key: stand.id,
            size: stand.size ?? '',
            description: stand.description ?? '',
        })),
    );
    const [draft, setDraft] = useState<StandDraft>(createEmptyDraft);
    const [editingKey, setEditingKey] = useState<number | null>(null);
    const nextClientKey = useRef(-1);

    const resetDraft = () => {
        setDraft(createEmptyDraft());
        setEditingKey(null);
    };

    const updateDraft = (field: keyof StandDraft, value: string) => {
        setDraft((currentDraft) => ({ ...currentDraft, [field]: value }));
    };

    const saveStand = () => {
        if (!draft.label.trim()) {
            return;
        }

        if (editingKey === null) {
            setStands((currentStands) => [
                ...currentStands,
                { ...draft, key: nextClientKey.current-- },
            ]);
        } else {
            setStands((currentStands) =>
                currentStands.map((stand) =>
                    stand.key === editingKey ? { ...stand, ...draft } : stand,
                ),
            );
        }

        resetDraft();
    };

    const editStand = (stand: Stand) => {
        setDraft({
            label: stand.label,
            size: stand.size,
            description: stand.description,
        });
        setEditingKey(stand.key);
    };

    const removeStand = (key: number) => {
        setStands((currentStands) =>
            currentStands.filter((stand) => stand.key !== key),
        );

        if (editingKey === key) {
            resetDraft();
        }
    };

    return {
        stands,
        draft,
        editingKey,
        updateDraft,
        saveStand,
        editStand,
        removeStand,
    };
};
