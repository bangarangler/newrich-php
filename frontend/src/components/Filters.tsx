import type { ChangeEvent } from 'react'
import type { SortDirection, SortField, StatusFilter } from '../api/items'

type FiltersProps = {
  search: string
  status: StatusFilter
  sort: SortField
  direction: SortDirection
  onSearchChange: (value: string) => void
  onStatusChange: (value: StatusFilter) => void
  onSortChange: (field: SortField) => void
  onDirectionToggle: () => void
}

export function Filters({
  search,
  status,
  sort,
  direction,
  onSearchChange,
  onStatusChange,
  onSortChange,
  onDirectionToggle,
}: FiltersProps) {
  const sortLabel = `${sort} (${direction})`

  return (
    <section className="filters-panel" aria-label="Filters">
      <div className="field-group field-grow">
        <label htmlFor="search">Search by name</label>
        <input
          id="search"
          name="search"
          type="search"
          value={search}
          placeholder="Try Alice or Diana"
          onChange={(event: ChangeEvent<HTMLInputElement>) => onSearchChange(event.target.value)}
        />
      </div>

      <div className="field-group">
        <label htmlFor="status">Status</label>
        <select
          id="status"
          name="status"
          value={status}
          onChange={(event: ChangeEvent<HTMLSelectElement>) =>
            onStatusChange(event.target.value as StatusFilter)
          }
        >
          <option value="all">All items</option>
          <option value="active">Active only</option>
          <option value="inactive">Inactive only</option>
        </select>
      </div>

      <div className="query-summary" aria-live="polite">
        <span>Sorted by</span>
        <strong>{sortLabel}</strong>
      </div>

      <div className="sort-controls" aria-label="Sorting controls">
        <span className="sort-controls-label">Sort by</span>
        <div className="sort-controls-actions">
          <button
            type="button"
            className={`sort-chip ${sort === 'name' ? 'is-active' : ''}`}
            onClick={() => onSortChange('name')}
          >
            Name
          </button>
          <button
            type="button"
            className={`sort-chip ${sort === 'active' ? 'is-active' : ''}`}
            onClick={() => onSortChange('active')}
          >
            Status
          </button>
          <button type="button" className="sort-chip" onClick={onDirectionToggle}>
            Direction: {direction}
          </button>
        </div>
      </div>
    </section>
  )
}
