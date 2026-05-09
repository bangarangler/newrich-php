import { useEffect, useState } from 'react'
import './index.css'
import { fetchItems, type Item, type SortDirection, type SortField, type StatusFilter } from './api/items'
import { Filters } from './components/Filters'
import { ItemsTable } from './components/ItemsTable'

const INITIAL_QUERY = {
  status: 'all' as StatusFilter,
  search: '',
  sort: 'name' as SortField,
  direction: 'asc' as SortDirection,
}

function App() {
  const [items, setItems] = useState<Item[]>([])
  const [status, setStatus] = useState<StatusFilter>(INITIAL_QUERY.status)
  const [search, setSearch] = useState(INITIAL_QUERY.search)
  const [sort, setSort] = useState<SortField>(INITIAL_QUERY.sort)
  const [direction, setDirection] = useState<SortDirection>(INITIAL_QUERY.direction)
  const [isLoading, setIsLoading] = useState(true)
  const [error, setError] = useState<string | null>(null)
  const isRefreshing = isLoading && items.length > 0

  useEffect(() => {
    let cancelled = false

    async function loadItems() {
      setIsLoading(true)
      setError(null)

      try {
        const response = await fetchItems({ status, search, sort, direction })

        if (!cancelled) {
          setItems(response.data)
        }
      } catch (loadError) {
        if (!cancelled) {
          setError(loadError instanceof Error ? loadError.message : 'Unable to load items right now.')
          setItems([])
        }
      } finally {
        if (!cancelled) {
          setIsLoading(false)
        }
      }
    }

    void loadItems()

    return () => {
      cancelled = true
    }
  }, [direction, search, sort, status])

  function handleSortChange(field: SortField) {
    if (field === sort) {
      setDirection((currentDirection) => (currentDirection === 'asc' ? 'desc' : 'asc'))
      return
    }

    setSort(field)
    setDirection('asc')
  }

  function handleDirectionToggle() {
    setDirection((currentDirection) => (currentDirection === 'asc' ? 'desc' : 'asc'))
  }

  return (
    <main className="app-shell">
      <section className="hero-panel">
        <p className="eyebrow">Coding challenge</p>
        <h1>Interactive item listing backed by the PHP API.</h1>
        <p className="hero-copy">
          Filter by status, search by name, and sort by column with the same query contract the backend exposes.
        </p>
      </section>

      <Filters
        search={search}
        status={status}
        sort={sort}
        direction={direction}
        onSearchChange={setSearch}
        onStatusChange={setStatus}
        onSortChange={handleSortChange}
        onDirectionToggle={handleDirectionToggle}
      />

      <section className="results-panel">
        <div className="results-header">
          <div>
            <p className="eyebrow">Results</p>
            <h2>{items.length} items</h2>
            {isRefreshing ? <p className="results-hint">Updating results...</p> : null}
          </div>
          <button type="button" className="ghost-button" onClick={() => {
            setStatus(INITIAL_QUERY.status)
            setSearch(INITIAL_QUERY.search)
            setSort(INITIAL_QUERY.sort)
            setDirection(INITIAL_QUERY.direction)
          }}>
            Reset filters
          </button>
        </div>

        {isLoading && items.length === 0 ? <p className="state-message">Loading items...</p> : null}
        {!isLoading && error ? <p className="state-message error">{error}</p> : null}
        {!isLoading && !error && items.length === 0 ? (
          <p className="state-message">No items match the current filters.</p>
        ) : null}

        {!error && items.length > 0 ? (
          <ItemsTable items={items} sort={sort} direction={direction} onSortChange={handleSortChange} />
        ) : null}
      </section>
    </main>
  )
}

export default App
