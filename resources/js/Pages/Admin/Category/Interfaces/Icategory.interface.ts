export interface ICategory {
    id?: number,
    parent_id: number | null,
    title: string,
    created_at?: string,
    updated_at?: string,
}
