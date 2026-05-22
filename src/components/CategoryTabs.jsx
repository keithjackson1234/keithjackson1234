import { categories } from '../data/menu'

export default function CategoryTabs({ active, onChange }) {
  return (
    <div className="sticky top-16 z-30 bg-sbcream border-b border-sbgreen-100 shadow-sm">
      <div className="max-w-7xl mx-auto px-4">
        <div className="flex gap-1 overflow-x-auto scrollbar-hide py-3">
          {categories.map((cat) => (
            <button
              key={cat.id}
              onClick={() => onChange(cat.id)}
              className={`flex items-center gap-2 px-5 py-2.5 rounded-full font-bold text-sm
                          whitespace-nowrap transition-all duration-200 flex-shrink-0
                          ${active === cat.id
                            ? 'bg-sbgreen-500 text-white shadow-md scale-105'
                            : 'bg-white text-sbgreen-700 hover:bg-sbgreen-100 border border-sbgreen-200'
                          }`}
            >
              <span className="text-base">{cat.icon}</span>
              {cat.label}
            </button>
          ))}
        </div>
      </div>
    </div>
  )
}
