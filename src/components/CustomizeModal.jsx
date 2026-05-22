import { useState } from 'react'
import { X, Plus, Minus } from 'lucide-react'

export default function CustomizeModal({ item, onClose, onAdd }) {
  const [size, setSize]   = useState(item.options.sizes?.[1] || item.options.sizes?.[0] || '')
  const [milk, setMilk]   = useState(item.options.milks?.[0] || '')
  const [syrup, setSyrup] = useState('')
  const [shots, setShots] = useState(item.options.shots?.[1] || item.options.shots?.[0] || 1)
  const [qty, setQty]     = useState(1)

  const sizeExtra = { Tall: 0, Grande: 0.5, Venti: 1 }
  const totalUnit = item.price + (sizeExtra[size] || 0)

  function handleAdd() {
    onAdd({
      ...item,
      size,
      milk,
      syrup,
      shots,
      qty,
      unitPrice: totalUnit,
      cartKey: `${item.id}-${size}-${milk}-${syrup}-${shots}`,
    })
    onClose()
  }

  return (
    <div className="fixed inset-0 z-50 flex items-end sm:items-center justify-center p-4"
         onClick={onClose}>
      <div className="absolute inset-0 bg-black/50 backdrop-blur-sm" />

      <div
        className="relative bg-white rounded-3xl shadow-2xl w-full max-w-md
                   animate-fade-in overflow-hidden"
        onClick={(e) => e.stopPropagation()}
      >
        {/* Header */}
        <div className="bg-gradient-to-r from-sbgreen-700 to-sbgreen-500 p-6 text-white">
          <button onClick={onClose}
                  className="absolute top-4 right-4 bg-white/20 hover:bg-white/30 rounded-full p-1.5 transition-colors">
            <X className="w-4 h-4" />
          </button>
          <div className="text-4xl mb-2">{item.emoji}</div>
          <h2 className="text-xl font-bold">{item.name}</h2>
          <p className="text-sbgreen-100 text-sm mt-1">{item.description}</p>
        </div>

        {/* Options */}
        <div className="p-5 space-y-5 max-h-[55vh] overflow-y-auto">
          {/* Size */}
          {item.options.sizes?.length > 0 && (
            <div>
              <p className="font-bold text-sbgreen-700 mb-2 text-sm uppercase tracking-wide">Taille</p>
              <div className="flex gap-2">
                {item.options.sizes.map((s) => (
                  <button key={s} onClick={() => setSize(s)}
                          className={`flex-1 py-2 rounded-xl text-sm font-bold border-2 transition-all
                                      ${size === s
                                        ? 'border-sbgreen-500 bg-sbgreen-50 text-sbgreen-700'
                                        : 'border-gray-200 text-gray-500 hover:border-sbgreen-200'}`}>
                    {s}
                    {s === 'Grande' && <span className="block text-xs font-normal">+0,50 €</span>}
                    {s === 'Venti'  && <span className="block text-xs font-normal">+1,00 €</span>}
                  </button>
                ))}
              </div>
            </div>
          )}

          {/* Milk */}
          {item.options.milks?.length > 0 && (
            <div>
              <p className="font-bold text-sbgreen-700 mb-2 text-sm uppercase tracking-wide">Lait</p>
              <div className="flex flex-wrap gap-2">
                {item.options.milks.map((m) => (
                  <button key={m} onClick={() => setMilk(m)}
                          className={`px-3 py-1.5 rounded-full text-sm border-2 transition-all
                                      ${milk === m
                                        ? 'border-sbgreen-500 bg-sbgreen-50 text-sbgreen-700 font-bold'
                                        : 'border-gray-200 text-gray-500 hover:border-sbgreen-200'}`}>
                    {m}
                  </button>
                ))}
              </div>
            </div>
          )}

          {/* Syrups */}
          {item.options.syrups?.length > 0 && (
            <div>
              <p className="font-bold text-sbgreen-700 mb-2 text-sm uppercase tracking-wide">
                Sirop <span className="font-normal text-gray-400">(optionnel)</span>
              </p>
              <div className="flex flex-wrap gap-2">
                <button onClick={() => setSyrup('')}
                        className={`px-3 py-1.5 rounded-full text-sm border-2 transition-all
                                    ${syrup === ''
                                      ? 'border-sbgreen-500 bg-sbgreen-50 text-sbgreen-700 font-bold'
                                      : 'border-gray-200 text-gray-500 hover:border-sbgreen-200'}`}>
                  Aucun
                </button>
                {item.options.syrups.map((s) => (
                  <button key={s} onClick={() => setSyrup(s)}
                          className={`px-3 py-1.5 rounded-full text-sm border-2 transition-all
                                      ${syrup === s
                                        ? 'border-sbgreen-500 bg-sbgreen-50 text-sbgreen-700 font-bold'
                                        : 'border-gray-200 text-gray-500 hover:border-sbgreen-200'}`}>
                    {s}
                  </button>
                ))}
              </div>
            </div>
          )}

          {/* Shots */}
          {item.options.shots?.length > 0 && (
            <div>
              <p className="font-bold text-sbgreen-700 mb-2 text-sm uppercase tracking-wide">Shots d'espresso</p>
              <div className="flex gap-2">
                {item.options.shots.map((n) => (
                  <button key={n} onClick={() => setShots(n)}
                          className={`w-10 h-10 rounded-xl text-sm font-bold border-2 transition-all
                                      ${shots === n
                                        ? 'border-sbgreen-500 bg-sbgreen-50 text-sbgreen-700'
                                        : 'border-gray-200 text-gray-500 hover:border-sbgreen-200'}`}>
                    {n}
                  </button>
                ))}
              </div>
            </div>
          )}
        </div>

        {/* Footer */}
        <div className="p-5 border-t border-gray-100 flex items-center gap-4">
          {/* Qty */}
          <div className="flex items-center gap-3 bg-gray-50 rounded-full px-3 py-1.5">
            <button onClick={() => setQty(q => Math.max(1, q - 1))}
                    className="w-7 h-7 rounded-full bg-sbgreen-100 flex items-center justify-center
                               hover:bg-sbgreen-200 transition-colors text-sbgreen-700">
              <Minus className="w-3.5 h-3.5" />
            </button>
            <span className="w-5 text-center font-bold text-sbgreen-700">{qty}</span>
            <button onClick={() => setQty(q => q + 1)}
                    className="w-7 h-7 rounded-full bg-sbgreen-500 flex items-center justify-center
                               hover:bg-sbgreen-600 transition-colors text-white">
              <Plus className="w-3.5 h-3.5" />
            </button>
          </div>

          <button onClick={handleAdd}
                  className="flex-1 bg-sbgreen-500 hover:bg-sbgreen-600 text-white font-bold
                             py-3 rounded-full transition-all active:scale-95 shadow-md">
            Ajouter — {(totalUnit * qty).toFixed(2)} €
          </button>
        </div>
      </div>
    </div>
  )
}
