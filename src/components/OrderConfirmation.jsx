import { CheckCircle, Clock, MapPin, X } from 'lucide-react'
import { useEffect, useState } from 'react'

export default function OrderConfirmation({ total, promoApplied, onClose }) {
  const orderNumber = Math.floor(10000 + Math.random() * 90000)
  const [seconds, setSeconds] = useState(0)
  const estimated = 15

  useEffect(() => {
    const t = setInterval(() => setSeconds((s) => s + 1), 1000)
    return () => clearInterval(t)
  }, [])

  const progress = Math.min((seconds / (estimated * 60)) * 100, 100)

  return (
    <div className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm">
      <div className="bg-white rounded-3xl shadow-2xl w-full max-w-sm overflow-hidden animate-bounce-in">
        {/* Success header */}
        <div className="bg-gradient-to-br from-sbgreen-700 to-sbgreen-500 p-8 text-center text-white">
          <div className="w-20 h-20 bg-white rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg">
            <CheckCircle className="w-10 h-10 text-sbgreen-500" />
          </div>
          <h2 className="text-2xl font-bold mb-1">Commande Confirmée !</h2>
          <p className="text-sbgreen-100 text-sm">Merci pour votre commande</p>
        </div>

        {/* Details */}
        <div className="p-6 space-y-4">
          <div className="bg-sbgreen-50 rounded-2xl p-4 flex items-center justify-between">
            <div>
              <p className="text-xs text-gray-500 uppercase tracking-wide">Numéro de commande</p>
              <p className="text-sbgreen-700 font-bold text-lg">#{orderNumber}</p>
            </div>
            <div className="text-right">
              <p className="text-xs text-gray-500 uppercase tracking-wide">Total payé</p>
              <p className="text-sbgreen-700 font-bold text-lg">{total.toFixed(2)} €</p>
            </div>
          </div>

          {promoApplied && (
            <div className="bg-yellow-50 border border-yellow-200 rounded-xl p-3 text-center">
              <p className="text-yellow-700 text-sm font-medium">🎉 Code promo STARBREW10 appliqué !</p>
            </div>
          )}

          {/* Progress */}
          <div className="space-y-2">
            <div className="flex items-center justify-between text-sm">
              <div className="flex items-center gap-1.5 text-sbgreen-700 font-medium">
                <Clock className="w-4 h-4" />
                Préparation en cours
              </div>
              <span className="text-gray-500">~{estimated} min</span>
            </div>
            <div className="bg-gray-100 rounded-full h-2.5 overflow-hidden">
              <div
                className="bg-gradient-to-r from-sbgreen-500 to-sbgreen-400 h-full rounded-full
                           transition-all duration-1000"
                style={{ width: `${Math.max(progress, 8)}%` }}
              />
            </div>
            <div className="flex justify-between text-xs text-gray-400">
              <span>Commande reçue ✓</span>
              <span>En préparation</span>
              <span>Prêt</span>
            </div>
          </div>

          <div className="flex items-center gap-2 text-sm text-gray-500 bg-gray-50 rounded-xl p-3">
            <MapPin className="w-4 h-4 text-sbgreen-500 flex-shrink-0" />
            <span>Retrait en boutique · StarBrew Centre-Ville</span>
          </div>
        </div>

        <div className="px-6 pb-6">
          <button
            onClick={onClose}
            className="w-full bg-sbgreen-500 hover:bg-sbgreen-600 text-white font-bold
                       py-3.5 rounded-2xl transition-all active:scale-95"
          >
            Continuer la commande
          </button>
        </div>
      </div>
    </div>
  )
}
