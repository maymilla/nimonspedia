import { useState, useEffect } from "react"
import { useNavigate } from "react-router-dom"
import { useApiCall } from "../hooks/useApiCall"
import { useDebounce } from "../hooks/useDebounce"
import { useToast, ToastContainer } from "../components/Toast"
import type { User } from "../types/User"
// import type { User, UserFlags } from "../types/User"
import AdminHeader from "../components/admin/AdminHeader"
import UserTable from "../components/admin/UserTable"
import ManageFlagsModal from "../components/admin/ManageFlagsModal"
import GlobalFlagsSection from "../components/admin/GlobalFlagsSection"
import "../styles/admin-dashboard.css"
import api from "../services/api"

// -------------------- Types --------------------


export interface GlobalFlags {
  auctionEnabled: boolean
  chatEnabled: boolean
  checkoutEnabled: boolean
}

// ------------------------------------------------

export default function AdminDashboardPage() {
  const navigate = useNavigate()
  const { loading } = useApiCall()
  const { toasts, showToast } = useToast()

  // const [adminInfo, setAdminInfo] = useState<{ name: string; email: string } | null>(null)
  const [users, setUsers] = useState<User[]>([])
  const [searchTerm, setSearchTerm] = useState("")
  const [currentPage, setCurrentPage] = useState(1)
  const [totalUsers, setTotalUsers] = useState(0)
  const [selectedUser, setSelectedUser] = useState<User | null>(null)
  const [globalFlags, setGlobalFlags] = useState<GlobalFlags | undefined>(undefined)

  const debouncedSearch = useDebounce(searchTerm, 300)

  // ----------- Check auth (optional) -----------
  useEffect(() => {
    // const token = localStorage.getItem("token")
    // if (!token) {
    //   navigate("/admin/login")
    //   return
    // }
    // fetchAdminInfo()
  }, [navigate])

  // Fetch users when search or page changes
  useEffect(() => {
    fetchUsers()
  }, [debouncedSearch, currentPage])

  // Fetch global flags
  useEffect(() => {
    fetchGlobalFlags()
  }, [])

  const fetchUsers = async () => {
    try {
      // const mockUsers: User[] = [
      //   {
      //     id: 1,
      //     name: "User 1",
      //     email: "user1@test.com",
      //     role: "buyer",
      //     balance: 50000,
      //     createdAt: "2024-01-15",
      //     flags: { checkout: true, chat: true, auction: false },
      //   },
      //   {
      //     id: 2,
      //     name: "User 2",
      //     email: "user2@test.com",
      //     role: "seller",
      //     balance: 150000,
      //     createdAt: "2024-01-20",
      //     flags: { checkout: true, chat: false, auction: true },
      //   },
      //   {
      //     id: 3,
      //     name: "User 3",
      //     email: "user3@test.com",
      //     role: "buyer",
      //     balance: 75000,
      //     createdAt: "2024-02-01",
      //     flags: { checkout: true, chat: true, auction: true },
      //   },
      // ]
      const res = await api.get<User[]>("/node/admin/users")
      const mockUsers = res.data

      const filtered = mockUsers.filter(
        (u) =>
          u.name.toLowerCase().includes(debouncedSearch.toLowerCase()) ||
          u.email.toLowerCase().includes(debouncedSearch.toLowerCase())
      )

      setUsers(filtered)
      setTotalUsers(filtered.length)
    } catch {
      showToast("Gagal memuat data user", "error")
    }
  }

  const fetchGlobalFlags = async () => {
    try {
      const res = await api.get<GlobalFlags>("/node/admin/features/global")
      setGlobalFlags(res.data)
    } catch {
      showToast("Gagal memuat global flags", "error")
    }
  }

  const handleLogout = () => {
    localStorage.removeItem("token")
    navigate("/admin/login")
  }

  const handleUpdateUserFlags = async (
    userId: number,
    flags: any,
    reasons: Record<string, string>
  ) => {
    try {
      await api.put(`/node/admin/users/${userId}/features`, {
        checkout: flags.checkout || false,
        chat: flags.chat || false,
        auction: flags.auction || false,
        reasons
      })
      showToast("Flag user berhasil diperbarui", "success")
      setSelectedUser(null)
      fetchUsers()
    } catch (error: any) {
      const errorMessage = error.response?.data?.error || "Gagal memperbarui flag user"
      showToast(errorMessage, "error")
    }
  }

  const handleUpdateGlobalFlags = async (
    flags: GlobalFlags,
    reasons: Record<string, string>
  ) => {
    try {
      await api.put("/node/admin/features/global", {
        auctionEnabled: flags.auctionEnabled,
        chatEnabled: flags.chatEnabled,
        checkoutEnabled: flags.checkoutEnabled,
        reasons
      })
      setGlobalFlags(flags)
      showToast("Global flags berhasil diperbarui", "success")
    } catch (error: any) {
      const errorMessage = error.response?.data?.error || "Gagal memperbarui global flags"
      showToast(errorMessage, "error")
    }
  }

  return (
    <div className="admin-dashboard">
      <AdminHeader onLogout={handleLogout} />

      <main className="admin-main">
        <div className="admin-container">
          {/* Search Bar */}
          <div className="admin-search-section">
            <input
              type="text"
              placeholder="Cari user berdasarkan nama atau email..."
              className="admin-search-input"
              value={searchTerm}
              onChange={(e) => {
                setSearchTerm(e.target.value)
                setCurrentPage(1)
              }}
            />
          </div>

          {/* User Table */}
          <UserTable
            users={users}
            loading={loading}
            currentPage={currentPage}
            totalUsers={totalUsers}
            onPageChange={setCurrentPage}
            onManageFlags={(user : User) => setSelectedUser(user)}
          />

          {/* Global Flags */}
          <GlobalFlagsSection
            flags={globalFlags}
            onUpdate={handleUpdateGlobalFlags}
          />
        </div>
      </main>

      {/* Manage Flags Modal */}
      {selectedUser && (
        <ManageFlagsModal
          user={selectedUser}
          onClose={() => setSelectedUser(null)}
          onSave={handleUpdateUserFlags}
        />
      )}

      {/* Toast */}
      <ToastContainer toasts={toasts} />
    </div>
  )
}
