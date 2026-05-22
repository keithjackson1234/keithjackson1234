import { menuItems } from '../data/menu'
import MenuCard from './MenuCard'

export default function Menu({ activeCategory, searchQuery, onAddToCart }) {
  const filtered = menuItems.filter((item) => {
    const matchCat    = item.category === activeCategory
    const matchSearch = item.name.toLowerCase().includes(searchQuery.toLowerCase()) ||
                        item.description.toLowerCase().includes(searchQuery.toLowerCase())
    return matchCat && matchSearch
  })

  if (filtered.length === 0) {
    return (
      <div className="text-center py-20 text-gray-400">
        <div className="text-5xl mb-4">🔍</div>
        <p className="text-lg font-medium">Aucun produit trouvé</p>
        <p className="text-sm mt-1">Essayez un autre terme de recherche</p>
      </div>
    )
  }

  return (
    <div className="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
      {filtered.map((item) => (
        <MenuCard key={item.id} item={item} onAddToCart={onAddToCart} />
      ))}
    </div>
  )
}
