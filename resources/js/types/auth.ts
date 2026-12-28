export type User = {
    id: number;
    first_name: string;
    last_name: string;
    email: string;
    avatar?: string;
    email_verified_at: string | null;
    created_at: string;
    updated_at: string;
    business_name: string;
    description: string;
    role: 'organizer' | 'vendor';
    [key: string]: unknown; // This allows for additional properties...
};

export type Auth = {
    user: User | null;
};
