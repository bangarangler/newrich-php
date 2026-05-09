type StatusBadgeProps = {
  active: boolean
}

export function StatusBadge({ active }: StatusBadgeProps) {
  return <span className={`status-badge ${active ? 'active' : 'inactive'}`}>{active ? 'Active' : 'Inactive'}</span>
}
