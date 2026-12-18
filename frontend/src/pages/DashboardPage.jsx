// =====================================================================
// TRANG QUẢN TRỊ – chỉ vào được khi đã đăng nhập (có accessToken)
// =====================================================================

import { useEffect, useState } from "react"
import { Navigate, useNavigate } from "react-router"
import axios from "axios"

const API_URL = import.meta.env.VITE_API_URL

export default function DashboardPage() {
    const navigate = useNavigate()

    // Token đã lưu lúc đăng nhập (chưa đăng nhập thì là null)
    const token = localStorage.getItem('accessToken')

    // Header gửi kèm mỗi request: Laravel (middleware jwt) đọc token từ "Authorization: Bearer ..."
    const headers = { Accept: 'application/json', Authorization: `Bearer ${token}` }

    // Lấy user đã lưu lúc đăng nhập → hiện tên ngay, không phải chờ API
    // Truyền HÀM vào useState: React chỉ chạy nó 1 lần lúc đầu
    const [user, setUser] = useState(() => JSON.parse(localStorage.getItem('user') || 'null'))

    // Xoá dữ liệu đăng nhập rồi về trang login
    // replace: true → bấm Back không quay lại dashboard được
    const logoutLocal = () => {
        localStorage.removeItem('accessToken')
        localStorage.removeItem('user')
        navigate('/login', { replace: true })
    }

    // Vào trang → hỏi server "token này là của ai?" để chắc token còn dùng được
    // Đây là chỗ ĐÚNG để dùng useEffect: làm việc với bên ngoài (gọi server)
    // (Chế độ dev sẽ thấy gọi 2 lần do <StrictMode> trong main.jsx, build thật chỉ 1 lần)
    useEffect(() => {
        if (!token) return                                                       // chưa đăng nhập → không gọi
        axios.get(`${API_URL}/auth/me`, {
            headers: { Accept: 'application/json', Authorization: `Bearer ${token}` },
        })
            .then((response) => setUser(response.data.data.user))              // token tốt → cập nhật user mới nhất
            .catch(() => {                                                       // token sai / hết hạn (401)
                localStorage.removeItem('accessToken')
                localStorage.removeItem('user')
                navigate('/login', { replace: true })                            // → bắt đăng nhập lại
            })
    }, [token, navigate])                                                        // chạy lại khi token đổi

    // Bấm "Đăng xuất"
    const handleLogout = async () => {
        try {
            await axios.post(`${API_URL}/auth/logout`, {}, { headers })           // báo server huỷ token
        } finally {
            logoutLocal()                                                        // dù server lỗi vẫn đăng xuất ở trình duyệt
        }
    }

    // Chưa đăng nhập mà gõ tay /dashboard → đẩy về login
    // Đặt sau tất cả hook (useState, useEffect, useNavigate)
    if (!token) {
        return <Navigate to="/login" replace />
    }

    return (
        <div className="min-h-screen bg-slate-50 font-sans">
            <main className="mx-auto max-w-2xl px-4 py-12">
                <div className="rounded-2xl bg-white p-8 shadow-sm ring-1 ring-slate-200">
                    <h1 className="mb-2 text-2xl font-bold text-slate-900">Trang quản trị</h1>
                    <p className="mb-6 text-slate-600">
                        {/* user?.name: user là null thì không báo lỗi, chỉ ra rỗng */}
                        Xin chào <strong>{user?.name}</strong>, bạn đã đăng nhập thành công.
                    </p>
                    <button
                        type="button"
                        onClick={handleLogout}
                        className="cursor-pointer rounded-xl bg-slate-900 px-4 py-2.5 font-semibold text-white hover:bg-slate-700"
                    >
                        Đăng xuất
                    </button>
                </div>
            </main>
        </div>
    )
}
