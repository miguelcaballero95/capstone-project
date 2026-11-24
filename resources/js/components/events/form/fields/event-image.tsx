import { FieldDescription, FieldLabel } from '@/components/ui/field';
import { ImagePlus, X } from 'lucide-react';
import { ChangeEvent, useEffect, useRef, useState } from 'react';

interface Props {
    label: string;
    name: string;
    hint?: string;
    errors?: string;
    value?: string;
    removeName?: string;
}

export const EventImage = (props: Props) => {

    const { label, name, hint, errors, value = '', removeName } = props;

    const inputRef = useRef<HTMLInputElement>(null);
    const [preview, setPreview] = useState<string>();

    // Track if the user has removed the image, so we can send a hidden input 
    // to the server to indicate that the image should be removed.
    const [removed, setRemoved] = useState(false);

    useEffect(() => {
        return () => {
            if (preview) URL.revokeObjectURL(preview);
        };
    }, [preview]);

    useEffect(() => {
        setRemoved(false);
        if (value) {
            setPreview(`/storage/${value}`);
        } else {
            setPreview(undefined);
        }
    }, [value]);

    // Handle file input changes
    const handleChange = (event: ChangeEvent<HTMLInputElement>) => {
        const file = event.target.files?.[0];
        setPreview(file ? URL.createObjectURL(file) : undefined);
        if (file) setRemoved(false);
    };

    const clear = () => {

        // Clear the file input and preview
        if (inputRef.current) inputRef.current.value = '';
        setPreview(undefined);

        // A stored image can't be detected as removed by the server from a missing file alone.
        if (value) setRemoved(true);
    };

    return (
        <div className="flex flex-col gap-2">
            <FieldLabel htmlFor={name}>
                {label}
            </FieldLabel>
            <div className="relative">
                <label
                    htmlFor={name}
                    className="group hover:border-primary hover:text-primary has-focus-visible:border-primary has-focus-visible:ring-ring/50 flex aspect-square w-full cursor-pointer flex-col items-center justify-center gap-3 overflow-hidden rounded-xl border-2 border-dashed border-slate-300 bg-slate-50 text-slate-500 transition hover:bg-blue-50 has-focus-visible:ring-3"
                >
                    {preview ? (
                        <img
                            src={preview}
                            alt={`${label} preview`}
                            className="size-full object-cover"
                        />
                    ) : (
                        <>
                            <span className="flex size-12 items-center justify-center rounded-full bg-white shadow-sm">
                                <ImagePlus size={22} />
                            </span>
                            <span className="text-sm font-semibold">
                                Click to upload
                            </span>
                            <span className="text-xs text-slate-400">
                                PNG or JPG
                            </span>
                        </>
                    )}
                    <input
                        ref={inputRef}
                        id={name}
                        name={name}
                        type="file"
                        accept="image/*"
                        className="sr-only"
                        onChange={handleChange}
                    />
                </label>
                {removed && removeName && (
                    <input type="hidden" name={removeName} value="1" />
                )}
                {preview && (
                    <button
                        type="button"
                        onClick={clear}
                        aria-label={`Remove ${label}`}
                        className="hover:text-destructive absolute top-2 right-2 flex size-8 cursor-pointer items-center justify-center rounded-full bg-white/90 text-slate-700 shadow-md transition hover:bg-white"
                    >
                        <X size={16} />
                    </button>
                )}
            </div>
            {hint && !errors && <FieldDescription>{hint}</FieldDescription>}
            {errors && (
                <FieldDescription className="text-destructive">
                    {errors}
                </FieldDescription>
            )}
        </div>
    );
};
