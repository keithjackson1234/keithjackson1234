import { useState } from 'react'
import { Plus, Sliders } from 'lucide-react'
import { badgeColors } from '../data/menu'
import CustomizeModal from './CustomizeModal'

export default function MenuCard({ item, onAddToCart }) {
  const [showModal, setShowModal] = useState(false)

  function handleQuickAdd() {
    if (item.customizable) {
      setShowModal(true)
    } else {
      onAddToCart({
        ...item,
        qty: 1,
        unitPrice: item.price,
        cartKey: String(item.id),
      })
    }
  }

  return (
    <>
      <div className="card flex flex-col overflow-hidden group animate-fade-in">
        {/* Emoji area */}
        <div className="bg-gradient-to-br from-sbgreen-50 to-sbgreen-100 flex items-center
                        justify-center h-36 text-6xl relative">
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
          <h3 className="font-bold text-sbgreen-700 text-base leading-snug">{item.name}</h3>
          <p className="text-gray-500 text-sm mt-1 leading-relaxed flex-1 line-clamp-2">
            {item.description}
          </p>

          {/* Footer */}
          <div className="flex items-center justify-between mt-4">
            <span className="text-sbgreen-600 font-bold text-lg">
              {item.price.toFixed(2)} €
            </span>

            <div className="flex gap-2">
              {item.customizable && (
                <button
                  onClick={() => setShowModal(true)}
                  title="Personnaliser"
                  className="w-9 h-9 rounded-full border-2 border-sbgreen-200 flex items-center
                             justify-center text-sbgreen-500 hover:border-sbgreen-500 hover:bg-sbgreen-50
                             transition-all active:scale-95"
                >
                  <Sliders className="w-4 h-4" />
                </button>
              )}
              <button
                onClick={handleQuickAdd}
                className="w-9 h-9 rounded-full bg-sbgreen-500 flex items-center justify-center
                           text-white hover:bg-sbgreen-600 active:scale-95 transition-all shadow-sm"
              >
                <Plus className="w-5 h-5" />
              </button>
            </div>
          </div>
        </div>
      </div>

      {showModal && (
        <CustomizeModal
          item={item}
          onClose={() => setShowModal(false)}
          onAdd={onAddToCart}
        />
      )}
    </>
  )
}
