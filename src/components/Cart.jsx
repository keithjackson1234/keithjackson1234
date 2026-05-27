import { X, Plus, Minus, Trash2, ShoppingBag, Tag } from 'lucide-react'
import { useState, useRef } from 'react'
import { gsap } from 'gsap'
import { useGSAP } from '@gsap/react'

export default function Cart({ cart, onClose, onUpdate, onRemove, onCheckout }) {
  const [promo, setPromo]         = useState('')
  const [promoApplied, setPromoApplied] = useState(false)
  const [promoError, setPromoError]     = useState('')

  const backdropRef = useRef(null)
  const panelRef    = useRef(null)

  // Slide panel in from right + fade backdrop on mount; cleanup is automatic on unmount
  useGSAP(() => {
    gsap.from(backdropRef.current, { autoAlpha: 0, duration: 0.3, ease: 'none' })
    gsap.from(panelRef.current,    { x: '100%',   duration: 0.35, ease: 'power3.out' })
  })

  const subtotal  = cart.reduce((s, i) => s + i.unitPrice * i.qty, 0)
  const discount  = promoApplied ? subtotal * 0.1 : 0
  const delivery  = 1.99
  const total     = subtotal - discount + delivery

  function applyPromo() {
    if (promo.toUpperCase() === 'STARBREW10') {
      setPromoApplied(true)
      setPromoError('')
    } else {
      setPromoError('Code invalide. Essayez STARBREW10')
    }
  }

  return (
    <div className="fixed inset-0 z-50 flex justify-end">
      {/* Backdrop */}
      <div ref={backdropRef}
           className="absolute inset-0 bg-black/50 backdrop-blur-sm"
           onClick={onClose} />

      {/* Panel — GSAP slide-in replaces the old CSS animate-slide-in-right */}
      <div ref={panelRef}
           className="relative bg-white w-full max-w-md h-full flex flex-col shadow-2xl">
        {/* Header */}
        <div className="bg-sbgreen-700 px-5 py-4 flex items-center justify-between">
          <div className="flex items-center gap-3 text-white">
            <ShoppingBag className="w-5 h-5" />
            <h2 className="text-lg font-bold">Mon Panier</h2>
            <span className="bg-sbgold text-white text-xs font-bold px-2 py-0.5 rounded-full">
              {cart.reduce((s, i) => s + i.qty, 0)}
            </span>
          </div>
          <button onClick={onClose}
                  className="text-white/70 hover:text-white p-1.5 rounded-lg hover:bg-white/10 transition-colors">
            <X className="w-5 h-5" />
          </button>
        </div>

        {/* Items */}
        <div className="flex-1 overflow-y-auto px-4 py-4 space-y-3">
          {cart.length === 0 ? (
            <div className="text-center py-16 text-gray-400">
              <ShoppingBag className="w-12 h-12 mx-auto mb-3 opacity-30" />
              <p className="font-medium">Votre panier est vide</p>
              <p className="text-sm mt-1">Explorez notre menu et ajoutez vos favoris !</p>
            </div>
          ) : (
            cart.map((item) => (
              <div key={item.cartKey}
                   className="bg-sbgreen-50 rounded-2xl p-3 flex gap-3 items-start">
                <div className="text-3xl flex-shrink-0 w-12 h-12 bg-white rounded-xl
                                flex items-center justify-center shadow-sm">
                  {item.emoji}
                </div>
                <div className="flex-1 min-w-0">
                  <p className="font-bold text-sbgreen-700 text-sm leading-snug truncate">
                    {item.name}
                  </p>
                  <div className="flex flex-wrap gap-1 mt-1">
                    {item.size && (
                      <span className="text-xs bg-sbgreen-100 text-sbgreen-700 px-2 py-0.5 rounded-full">
                        {item.size}
                      </span>
                    )}
                    {item.milk && (
                      <span className="text-xs bg-sbgreen-100 text-sbgreen-700 px-2 py-0.5 rounded-full">
                        {item.milk}
                      </span>
                    )}
                    {item.syrup && (
                      <span className="text-xs bg-yellow-100 text-yellow-700 px-2 py-0.5 rounded-full">
                        {item.syrup}
                      </span>
                    )}
                  </div>
                  <p className="text-sbgreen-500 font-bold text-sm mt-1.5">
                    {(item.unitPrice * item.qty).toFixed(2)} €
                  </p>
                </div>

                <div className="flex flex-col items-end gap-2">
                  <button onClick={() => onRemove(item.cartKey)}
                          className="text-red-400 hover:text-red-600 transition-colors p-0.5">
                    <Trash2 className="w-3.5 h-3.5" />
                  </button>
                  <div className="flex items-center gap-1">
                    <button onClick={() => onUpdate(item.cartKey, item.qty - 1)}
                            className="w-6 h-6 rounded-full bg-white border border-sbgreen-200 flex
                                       items-center justify-center text-sbgreen-700 hover:bg-sbgreen-100
                                       transition-colors">
                      <Minus className="w-3 h-3" />
                    </button>
                    <span className="w-5 text-center text-sm font-bold text-sbgreen-700">{item.qty}</span>
                    <button onClick={() => onUpdate(item.cartKey, item.qty + 1)}
                            className="w-6 h-6 rounded-full bg-sbgreen-500 flex items-center justify-center
                                       text-white hover:bg-sbgreen-600 transition-colors">
                      <Plus className="w-3 h-3" />
                    </button>
                  </div>
                </div>
              </div>
            ))
          )}
        </div>

        {/* Promo */}
        {cart.length > 0 && (
          <div className="px-4 pb-3">
            <div className="flex gap-2">
              <div className="flex-1 relative">
                <Tag className="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" />
                <input
                  type="text"
                  placeholder="Code promo (ex: STARBREW10)"
                  value={promo}
                  onChange={(e) => { setPromo(e.target.value); setPromoError('') }}
                  className="w-full pl-9 pr-3 py-2.5 border-2 border-gray-200 rounded-xl text-sm
                             focus:outline-none focus:border-sbgreen-400 transition-colors"
                />
              </div>
              <button onClick={applyPromo}
                      disabled={promoApplied}
                      className="px-4 py-2.5 bg-sbgreen-500 text-white font-bold rounded-xl text-sm
                                 hover:bg-sbgreen-600 active:scale-95 transition-all disabled:opacity-50">
                {promoApplied ? '✓' : 'OK'}
              </button>
            </div>
            {promoError   && <p className="text-red-500 text-xs mt-1">{promoError}</p>}
            {promoApplied && <p className="text-sbgreen-600 text-xs mt-1 font-medium">✓ -10% appliqué !</p>}
          </div>
        )}

        {/* Summary */}
        {cart.length > 0 && (
          <div className="border-t border-gray-100 px-4 py-4 bg-white">
            <div className="space-y-2 text-sm mb-4">
              <div className="flex justify-between text-gray-600">
                <span>Sous-total</span>
                <span>{subtotal.toFixed(2)} €</span>
              </div>
              {promoApplied && (
                <div className="flex justify-between text-sbgreen-600 font-medium">
                  <span>Réduction -10%</span>
                  <span>-{discount.toFixed(2)} €</span>
                </div>
              )}
              <div className="flex justify-between text-gray-600">
                <span>Frais de service</span>
                <span>{delivery.toFixed(2)} €</span>
              </div>
              <div className="flex justify-between font-bold text-sbgreen-700 text-base pt-2
                              border-t border-gray-100">
                <span>Total</span>
                <span>{total.toFixed(2)} €</span>
              </div>
            </div>

            <button
              onClick={() => onCheckout(total, promoApplied)}
              className="w-full bg-sbgreen-500 hover:bg-sbgreen-600 text-white font-bold
                         py-4 rounded-2xl transition-all active:scale-95 shadow-lg text-base"
            >
              Commander — {total.toFixed(2)} €
            </button>
          </div>
        )}
      </div>
    </div>
  )
}
