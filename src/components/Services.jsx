import { services } from '../data/services'
import ServiceCard from './ServiceCard'

export default function Services({ activeCategory, searchQuery, onSelect }) {
  const filtered = services.filter((item) => {
    const matchCat    = activeCategory === 'all' || item.category === activeCategory
    const q           = searchQuery.toLowerCase()
    const matchSearch = item.name.toLowerCase().includes(q) ||
                        item.description.toLowerCase().includes(q)
    return matchCat && matchSearch
  })

  if (filtered.length === 0) {
    return (
      <div className="text-center py-20 text-gray-400">
        <div className="text-5xl mb-4">🔍</div>
        <p className="text-lg font-medium">Aucun service trouvé</p>
        <p className="text-sm mt-1">Essayez un autre terme de recherche</p>
      </div>
    )
  }

  return (
    <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
      {filtered.map((item) => (
        <ServiceCard key={item.id} item={item} onSelect={onSelect} />
      ))}
    </div>
  )
}
