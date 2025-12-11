import { useState } from "react"
import "../../styles/global-flags.css"

export type GlobalFlags = {
  auctionEnabled: boolean
  chatEnabled: boolean
  checkoutEnabled: boolean
}

export type GlobalFlagReasons = {
  auction: string
  chat: string
  checkout: string
}

interface GlobalFlagsSectionProps {
  flags?: GlobalFlags; // optional
  onUpdate: (flags: GlobalFlags, reasons: GlobalFlagReasons) => void;
}

export default function GlobalFlagsSection({ flags, onUpdate }: GlobalFlagsSectionProps) {
  const [editMode, setEditMode] = useState(false)
  const [localFlags, setLocalFlags] = useState<GlobalFlags>(
    flags ?? { auctionEnabled: true, chatEnabled: true, checkoutEnabled: true }
  )
  const [reasons, setReasons] = useState<GlobalFlagReasons>({
    auction: "",
    chat: "",
    checkout: "",
  })
  const [showConfirm, setShowConfirm] = useState(false)
  const [errors, setErrors] = useState<Record<string, string>>({})

  const flagOptions = [
    { key: "auctionEnabled" as const, label: "Auction Enabled" },
    { key: "chatEnabled" as const, label: "Chat Enabled" },
    { key: "checkoutEnabled" as const, label: "Checkout Enabled" },
  ]

  const handleToggle = (key: keyof GlobalFlags) => {
    setLocalFlags((prev) => ({
      ...prev,
      [key]: !prev[key],
    }))
  }

  const handleReasonChange = (key: keyof GlobalFlagReasons, value: string) => {
    setReasons((prev) => ({
      ...prev,
      [key]: value,
    }))
  }

  const validateForm = () => {
    const newErrors: Record<string, string> = {}

    flagOptions.forEach(({ key }) => {
      const reasonKey = key.replace("Enabled", "").toLowerCase() as keyof GlobalFlagReasons

      if (!localFlags[key] && reasons[reasonKey].length < 20) {
        newErrors[reasonKey] = "Alasan harus minimal 20 karakter jika flag dinonaktifkan"
      }
    })

    setErrors(newErrors)
    return Object.keys(newErrors).length === 0
  }

  const handleSave = () => {
    if (validateForm()) {
      setShowConfirm(true)
    }
  }

  const handleConfirm = () => {
    onUpdate(localFlags, reasons)
    setEditMode(false)
    setShowConfirm(false)
  }

  if (!flags) return null

  return (
    <div className="global-flags-section">
      <div className="global-flags-warning">⚠️ Perhatian: Mengubah global flags akan mempengaruhi semua user!</div>

      <div className="global-flags-container">
        <h2>Global Feature Flags</h2>

        {editMode ? (
          <div className="flags-edit-mode">
            {flagOptions.map(({ key, label }) => {
              const reasonKey = key.replace("Enabled", "").toLowerCase() as keyof GlobalFlagReasons

              return (
                <div key={key} className="flag-item">
                  <div className="flag-header">
                    <label className="flag-toggle">
                      <input
                        type="checkbox"
                        checked={localFlags[key]}
                        onChange={() => handleToggle(key)}
                      />
                      <span className={`toggle-status ${localFlags[key] ? "enabled" : "disabled"}`}>
                        {label}: {localFlags[key] ? "✓ Aktif" : "✗ Nonaktif"}
                      </span>
                    </label>
                  </div>

                  {!localFlags[key] && (
                    <div className="flag-reason">
                      <textarea
                        placeholder={`Alasan menonaktifkan ${label}...`}
                        value={reasons[reasonKey]}
                        onChange={(e) => handleReasonChange(reasonKey, e.target.value)}
                        className="reason-input"
                      />
                      {errors[reasonKey] && <span className="error-text">{errors[reasonKey]}</span>}
                    </div>
                  )}
                </div>
              )
            })}

            <div className="edit-buttons">
              <button
                className="btn btn-secondary"
                onClick={() => {
                  setEditMode(false)
                  setLocalFlags(flags)
                  setReasons({ auction: "", chat: "", checkout: "" })
                }}
              >
                Batal
              </button>

              <button className="btn btn-edit-global" onClick={handleSave}>
                Simpan Perubahan
              </button>
            </div>
          </div>
        ) : (
          <div className="flags-view-mode">
            {flagOptions.map(({ key, label }) => (
              <div key={key} className={`flag-status ${localFlags[key] ? "enabled" : "disabled"}`}>
                <span>{label}</span>
                <span className="status-indicator">{localFlags[key] ? "✓ Aktif" : "✗ Nonaktif"}</span>
              </div>
            ))}

            <button className="btn btn-edit-global" onClick={() => setEditMode(true)}>
              Edit Global Flags
            </button>
          </div>
        )}
      </div>

      {showConfirm && (
        <>
          <div className="modal-overlay" onClick={() => setShowConfirm(false)} />

          <div className="confirm-modal">
            <p>Yakin ingin mengubah global flags?</p>

            <div className="confirm-buttons">
              <button className="btn btn-secondary" onClick={() => setShowConfirm(false)}>
                Batal
              </button>
              <button className="btn btn-edit-global" onClick={handleConfirm}>
                Konfirmasi
              </button>
            </div>
          </div>
        </>
      )}
    </div>
  )
}
