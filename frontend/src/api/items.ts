export type StatusFilter = 'all' | 'active' | 'inactive'
export type SortField = 'name' | 'active'
export type SortDirection = 'asc' | 'desc'

export type Item = {
  name: string
  active: boolean
}

export type ItemsResponse = {
  data: Item[]
  meta: {
    status: StatusFilter
    search: string
    sort: SortField
    direction: SortDirection
    count: number
  }
}

export type ItemsQuery = {
  status: StatusFilter
  search: string
  sort: SortField
  direction: SortDirection
}

export async function fetchItems(query: ItemsQuery): Promise<ItemsResponse> {
  const searchParams = new URLSearchParams({
    status: query.status,
    search: query.search,
    sort: query.sort,
    direction: query.direction,
  })

  const response = await fetch(`/items?${searchParams.toString()}`)

  if (!response.ok) {
    throw new Error('Unable to load items right now.')
  }

  return (await response.json()) as ItemsResponse
}
