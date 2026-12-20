export type RecentSession<TSlot> = {
    id: string;
    season: number | null;
    startedAt: string | null;
    finished: boolean;
    slots: TSlot[];
};

export type RecentGame = {
    id: number;
    name: string;
    boxartUrl: string | null;
    lastPlayedAt: string | null;
};

export type ArchipelagoGameOption = {
    id: number;
    name: string;
};

export type SteamGridCandidate = {
    id: string;
    name: string;
    boxartUrl: string | null;
};
