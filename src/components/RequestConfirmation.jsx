import { CheckCircle, Mail, Phone } from 'lucide-react'

export default function RequestConfirmation({ request, onClose }) {
  const refNumber = Math.floor(10000 + Math.random() * 90000)

  return (
    <div className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm">
      <div className="bg-white rounded-3xl shadow-2xl w-full max-w-sm overflow-hidden animate-bounce-in">
        {/* Success header */}
        <div className="bg-gradient-to-br from-clay-700 to-clay-500 p-8 text-center text-white">
          <div className="w-20 h-20 bg-white rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg">
            <CheckCircle className="w-10 h-10 text-clay-500" />
          </div>
          <h2 className="text-2xl font-bold mb-1">Demande envoyée !</h2>
          <p className="text-clay-100 text-sm">Merci, {request.name.split(' ')[0]} 👋</p>
        </div>

        {/* Details */}
        <div className="p-6 space-y-4">
          <div className="bg-clay-50 rounded-2xl p-4">
            <div className="flex items-center justify-between">
              <div>
                <p className="text-xs text-gray-500 uppercase tracking-wide">Référence</p>
                <p className="text-clay-700 font-bold text-lg">#{refNumber}</p>
              </div>
              <div className="text-3xl">{request.service.emoji}</div>
            </div>
            <p className="text-clay-700 font-bold text-sm mt-2">{request.service.name}</p>
          </div>

          {request.urgent && (
            <div className="bg-red-50 border border-red-200 rounded-xl p-3 text-center">
              <p className="text-red-600 text-sm font-medium">⚠️ Demande signalée comme urgente</p>
            </div>
          )}

          <p className="text-gray-600 text-sm text-center leading-relaxed">
            Un artisan qualifié pour <strong>{request.service.name.toLowerCase()}</strong> va
            étudier votre demande et vous recontacter sous 24h.
          </p>

          <div className="space-y-2">
            <div className="flex items-center gap-2 text-sm text-gray-500 bg-gray-50 rounded-xl p-3">
              <Phone className="w-4 h-4 text-clay-500 flex-shrink-0" />
              <span className="truncate">{request.phone}</span>
            </div>
            <div className="flex items-center gap-2 text-sm text-gray-500 bg-gray-50 rounded-xl p-3">
              <Mail className="w-4 h-4 text-clay-500 flex-shrink-0" />
              <span className="truncate">{request.email}</span>
            </div>
          </div>
        </div>

        <div className="px-6 pb-6">
          <button
            onClick={onClose}
            className="w-full bg-clay-500 hover:bg-clay-600 text-white font-bold
                       py-3.5 rounded-2xl transition-all active:scale-95"
          >
            Parfait, merci !
          </button>
        </div>
      </div>
    </div>
  )
}
