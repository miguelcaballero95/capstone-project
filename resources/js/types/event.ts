export type EventSummary = {
    id: number;
    name: string;
    dates: string;
    city: string;
    category: string;
    description?: string;
    image_path?: string;
};

export type OrganizerEventSummary = EventSummary & {
    stands_count: number;
    taken_stands_count: number;
    is_complete: boolean;
};

export type EventDetails = EventSummary & {
    organizer: {
        id: number;
        business_name?: string;
        email?: string;
    };
    location?: string;
    map_path?: string;
    stands?: Stand[];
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
    /** The signed-in vendor's own application for this stand. */
    application?: {
        id: number;
        status: Application['status'];
    } | null;
};

export type Application = {
    id: number;
    stand_id: number;
    user_id: number;
    message: string;
    status: 'pending' | 'approved' | 'rejected';
    submitted_at: string;
    stand: Stand;
    event: EventDetails;
};

export type VendorApplicationRow = {
    id: number;
    event_name: string;
    event_dates: string;
    city: string;
    stand_label: string;
    status: Application['status'];
    submitted_at: string;
};

export type EventPeriod = 'upcoming' | 'past';

export type DashboardStand = {
    id: number;
    label: string;
    size: string | null;
    description: string | null;
    is_taken: boolean;
    pending_count: number;
};

export type DashboardEvent = {
    id: number;
    name: string;
    dates: string;
    city: string;
    category: string;
    description: string | null;
    location: string | null;
    image_path: string | null;
    map_path: string | null;
    is_past: boolean;
    stands: DashboardStand[];
};

export type DashboardApplicationRow = {
    id: number;
    vendor_name: string;
    event_name: string;
    stand_label: string;
    status: Application['status'];
    submitted_at: string;
};

export type DashboardStandFilter = {
    id: number;
    label: string;
    event_name: string;
};

export type DashboardApplication = {
    id: number;
    status: Application['status'];
    message: string;
    submitted_at: string;
    vendor: {
        business_name: string | null;
        email: string;
    };
    stand: {
        label: string;
        size: string | null;
        description: string | null;
    };
    event: {
        id: number;
        name: string;
        dates: string;
        location: string | null;
        city: string;
    };
    other_pending_count: number;
    is_stand_taken: boolean;
};

export type DashboardOverviewEvent = {
    id: number;
    name: string;
    dates: string;
    city: string;
    taken: number;
    pending: number;
    open: number;
};

export type DashboardWaitingApplication = {
    id: number;
    vendor_name: string;
    stand_label: string;
    event_name: string;
    submitted_at: string;
};
