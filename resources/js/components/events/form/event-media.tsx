import { EventImage } from '@/components/events/form/fields/event-image';
import { FormSection } from '@/components/shared/form-section';
import type { EventType } from '@/types/event';
import { Images } from 'lucide-react';

interface Props {
    event?: EventType;
    errors: {
        featuredImage?: string;
        mapImage?: string;
    };
}

export const EventMedia = ({ event, errors }: Props) => {
    return (
        <FormSection
            icon={<Images size={20} />}
            title="Images"
            description="A cover image for your listing and a map of the venue layout."
        >
            <div className="grid gap-5 sm:grid-cols-2">
                <EventImage
                    label="Featured event image"
                    name="featuredImage"
                    hint="Shown on the event card."
                    errors={errors.featuredImage}
                    value={event?.image_path || ''}
                    removeName="removeFeaturedImage"
                />
                <EventImage
                    label="Event map image"
                    name="mapImage"
                    hint="Helps vendors find their stall."
                    errors={errors.mapImage}
                    value={event?.map_path || ''}
                    removeName="removeMapImage"
                />
            </div>
        </FormSection>
    );
};
