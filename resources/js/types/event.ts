export type EventSummary = {
    id: number;
    name: string;
    dates: string;
    city: string;
    category: string;
    description?: string;
    image_path?: string;
    is_complete: boolean;
};

export type EventDetails = EventSummary & {
    organizer: {
        id: number;
        business_name?: string;
        email: string;
    };
    location?: string;
    map_path?: string;
    stands?: Stand[];
    isPastEvent: boolean;
};

export type Category = {
    value: string;
    label: string;
};

export type City = Category;

export type EventType = {
    id: number;
    name: string;
    description?: string;
    start_date: string;
    end_date: string;
    location?: string;
    image_path?: string;
    map_path?: string;
    category?: string;
    city?: string;
    stands?: {
        id: number;
        label: string;
        description?: string;
        size?: string;
    }[];
};

export type EventCategoryType = {
    value: string;
    label: string;
};

export type CityType = EventCategoryType;

export type Stand = {
    id: number;
    label: string;
    size: string;
    description: string;
    applications: {
        approved: number;
        pending: number;
    };
};

export type ApplicationType = {
    id: number;
    event: {
        id: number;
        name: string;
        organizer: {
            id: number;
            first_name: string;
            last_name: string;
            business_name?: string;
            email: string;
        };
    };
    stand: Stand;
    stand_id: number;
    user_id: number;
    message: string;
    status: 'pending' | 'approved' | 'rejected';
    submitted_at: string;
    user: {
        business_name?: string;
        first_name: string;
        last_name: string;
        email: string;
        id: number;
    };
};
