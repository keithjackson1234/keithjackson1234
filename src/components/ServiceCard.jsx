import { Clock, ArrowRight } from 'lucide-react'
import { badgeColors } from '../data/services'

export default function ServiceCard({ item, onSelect }) {
  return (
    <div className="card flex flex-col overflow-hidden group animate-fade-in">
      {/* Emoji area */}
      <div className="bg-gradient-to-br from-clay-50 to-clay-100 flex items-center
                      justify-center h-32 text-5xl relative">
        {item.badge && (
          <span className={`absolute top-3 left-3 text-xs font-bold px-2.5 py-1 rounded-full
                            shadow-sm ${badgeColors[item.badge] || 'bg-gray-200 text-gray-700'}`}>
            {item.badge}
          </span>
        )}
        <span className="group-hover:scale-110 transition-transform duration-300 drop-shadow">
          {item.emoji}
        </span>
      </div>

      {/* Content */}
      <div className="p-4 flex flex-col flex-1">
        <h3 className="font-bold text-clay-700 text-base leading-snug">{item.name}</h3>
        <p className="text-gray-500 text-sm mt-1 leading-relaxed flex-1 line-clamp-2">
          {item.description}
        </p>

        <div className="flex items-center gap-1.5 text-gray-400 text-xs mt-3">
          <Clock className="w-3.5 h-3.5" />
          {item.duration}
        </div>

        {/* Footer */}
        <div className="flex items-center justify-between mt-3">
          <div>
            <span className="text-clay-600 font-bold text-lg">
              Dès {item.priceFrom} €
            </span>
            <span className="text-gray-400 text-xs"> / {item.unit}</span>
          </div>

          <button
            onClick={() => onSelect(item)}
            className="flex items-center gap-1.5 bg-clay-500 hover:bg-clay-600 text-white
                       font-bold text-sm px-4 py-2 rounded-full transition-all active:scale-95 shadow-sm"
          >
            Choisir
            <ArrowRight className="w-4 h-4" />
          </button>
        </div>
      </div>
    </div>
  )
}
