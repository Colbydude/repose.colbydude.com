export type User = {
    id: number;
    discord_id: string;
    username: string;
    email: string;
    created_at: string;
    updated_at: string;
    [key: string]: unknown;
};

export type Auth = {
    user: User;
};
