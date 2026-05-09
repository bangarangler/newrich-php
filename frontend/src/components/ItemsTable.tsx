import type { Item, SortDirection, SortField } from '../api/items'
import { StatusBadge } from './StatusBadge'

type ItemsTableProps = {
  items: Item[]
  sort: SortField
  direction: SortDirection
  onSortChange: (field: SortField) => void
}

export function ItemsTable({ items, sort, direction, onSortChange }: ItemsTableProps) {
  return (
    <>
      <div className="desktop-table" role="region" aria-label="Items table">
        <table>
          <thead>
            <tr>
              <SortableHeader
                label="Name"
                field="name"
                activeSort={sort}
                direction={direction}
                onSortChange={onSortChange}
              />
              <SortableHeader
                label="Status"
                field="active"
                activeSort={sort}
                direction={direction}
                onSortChange={onSortChange}
              />
            </tr>
          </thead>
          <tbody>
            {items.map((item) => (
              <tr key={item.name}>
                <td>{item.name}</td>
                <td>
                  <StatusBadge active={item.active} />
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>

      <div className="mobile-cards" aria-label="Items list">
        {items.map((item) => (
          <article key={item.name} className="item-card">
            <div>
              <p className="eyebrow">Item name</p>
              <h2>{item.name}</h2>
            </div>
            <div>
              <p className="eyebrow">Status</p>
              <StatusBadge active={item.active} />
            </div>
          </article>
        ))}
      </div>
    </>
  )
}

type SortableHeaderProps = {
  label: string
  field: SortField
  activeSort: SortField
  direction: SortDirection
  onSortChange: (field: SortField) => void
}

function SortableHeader({ label, field, activeSort, direction, onSortChange }: SortableHeaderProps) {
  const isActive = activeSort === field
  const arrow = !isActive ? '↕' : direction === 'asc' ? '↑' : '↓'

  return (
    <th scope="col">
      <button
        type="button"
        className={`sort-button ${isActive ? 'is-active' : ''}`}
        onClick={() => onSortChange(field)}
      >
        <span>{label}</span>
        <span aria-hidden="true" className="sort-arrow">
          {arrow}
        </span>
      </button>
    </th>
  )
}
