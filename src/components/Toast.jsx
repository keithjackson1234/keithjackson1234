import { useEffect } from 'react'
import { CheckCircle } from 'lucide-react'

export default function Toast({ message, onClose }) {
  useEffect(() => {
    const t = setTimeout(onClose, 2500)
    return () => clearTimeout(t)
  }, [onClose])

  return (
    <div className="fixed bottom-6 left-1/2 -translate-x-1/2 z-50 animate-bounce-in">
      <div className="bg-sbgreen-700 text-white px-5 py-3 rounded-full shadow-lg
                      flex items-center gap-2 text-sm font-medium whitespace-nowrap">
        <CheckCircle className="w-4 h-4 text-sbgreen-300" />
        {message}
      </div>
    </div>
  )
}
