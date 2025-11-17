export interface FacultyMember {
    id: number
    first_name: string
    last_name: string
    rank: string | null
    designation: string | null
    status: string | null
    availability: string | null
    created_at: string
}
// Laravel SimplePaginator type
export interface SimplePaginatedData<T> {
    data: T[]
    path: string
    per_page: number
    next_page_url: string | null
    prev_page_url: string | null
}
