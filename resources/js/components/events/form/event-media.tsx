import { FormSection } from '@/components/shared/form-section';
import { ImageUpload } from '@/components/shared/image-upload';
import { Images } from 'lucide-react';

interface Props {
    errors: {
        featuredImage?: string;
        mapImage?: string;
    };
}

export const EventMedia = ({ errors }: Props) => {
    return (
        <FormSection
            icon={<Images size={20} />}
            title="Images"
            description="A cover image for your listing and a map of the venue layout."
        >
            <div className="grid gap-5 sm:grid-cols-2">
                <ImageUpload
                    label="Featured event image"
                    name="featuredImage"
                    hint="Shown on the event card."
                    errors={errors.featuredImage}
                />
                <ImageUpload
                    label="Event map image"
                    name="mapImage"
                    hint="Helps vendors find their stall."
                    errors={errors.mapImage}
                />
            </div>
        </FormSection>
    );
};
