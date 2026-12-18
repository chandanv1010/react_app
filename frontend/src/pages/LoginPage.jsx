// =====================================================================
// TRANG ĐĂNG NHẬP – toàn bộ code nằm trong 1 file này
// Luồng chạy:
//   1. Người dùng gõ email, mật khẩu  → lưu vào state "values"
//   2. Mỗi lần render                 → kiểm tra lỗi (validate)
//   3. Bấm "Đăng nhập"                → còn lỗi thì dừng, hết lỗi thì gọi API Laravel
//   4. API trả về token               → lưu vào localStorage → chuyển sang /dashboard
// =====================================================================

// useState: tạo biến "state", khi state đổi thì React vẽ lại giao diện
import { useState } from "react"

// Navigate:    component dùng để chuyển trang ngay trong JSX
// useNavigate: hook trả về hàm navigate() để chuyển trang trong code (sau khi đăng nhập xong)
import { Navigate, useNavigate } from "react-router"

// axios: thư viện gọi API (gửi request lên server, nhận JSON về)
import axios from "axios"


// ---------------------------------------------------------------------
// PHẦN 1: CÁC LUẬT KIỂM TRA (VALIDATE)
// ---------------------------------------------------------------------

// Mẫu email hợp lệ: có chữ + @ + chữ + dấu chấm + chữ  (vd: an@gmail.com)
const EMAIL_RE = /^[^\s@]+@[^\s@]+\.[^\s@]+$/

// Mỗi luật là "hàm tạo ra hàm":
//   - Lần gọi 1: truyền câu báo lỗi          → rules.required('Email bắt buộc...')
//   - Lần gọi 2: truyền giá trị cần kiểm tra → trả '' nếu đúng, trả câu báo lỗi nếu sai
const rules = {
    // Bắt buộc nhập: cắt khoảng trắng 2 đầu (trim), còn chữ thì đúng
    required: (msg) => (value) => (value.trim() ? '' : msg),

    // Đúng định dạng email. Ô trống thì bỏ qua (để luật required lo), tránh báo 2 lỗi cùng lúc
    email: (msg) => (value) => (!value || EMAIL_RE.test(value.trim()) ? '' : msg),

    // Tối thiểu n ký tự. Ô trống cũng bỏ qua giống luật email
    minLength: (n, msg) => (value) => (!value || value.length >= n ? '' : msg),
}

// Luật cho từng ô của form đăng nhập (khớp với LoginRequest.php bên Laravel)
// Các luật trong mảng chạy lần lượt từ trên xuống
const loginSchema = {
    email: [
        rules.required('Email bắt buộc phải nhập.'),
        rules.email('Không đúng định dạng Email.'),
    ],
    password: [
        rules.required('Mật khẩu bắt buộc phải nhập.'),
        rules.minLength(6, 'Mật khẩu phải có tối thiểu 6 ký tự.'),
    ],
}

// Kiểm tra CẢ form, trả về object chỉ chứa các ô có lỗi
// Ví dụ: values = { email: 'abc', password: '' }
//   → { email: 'Không đúng định dạng Email.', password: 'Mật khẩu bắt buộc phải nhập.' }
function validateForm(schema, values) {
    const errors = {}                                  // nơi gom lỗi

    for (const name in schema) {                       // name lần lượt là 'email', 'password'
        for (const rule of schema[name]) {             // chạy từng luật của ô đó
            const error = rule(values[name])           // gọi luật với giá trị của ô
            if (error) {                               // có lỗi:
                errors[name] = error                   //   ghi lại lỗi
                break                                  //   dừng, mỗi ô chỉ cần 1 lỗi
            }
        }
    }

    return errors                                      // form hợp lệ thì trả về {}
}


// ---------------------------------------------------------------------
// PHẦN 2: COMPONENT TRANG ĐĂNG NHẬP
// ---------------------------------------------------------------------

// Địa chỉ API, lấy từ file .env (Vite chỉ cho đọc biến bắt đầu bằng VITE_)
const API_URL = import.meta.env.VITE_API_URL

export default function LoginPage() {
    const navigate = useNavigate()                     // hàm chuyển trang

    // ----- STATE -----
    const [values, setValues] = useState({ email: '', password: '' })   // dữ liệu 2 ô input
    const [touched, setTouched] = useState({})                           // ô nào đã chạm vào rồi rời đi, vd { email: true }
    const [serverErrors, setServerErrors] = useState({})                 // lỗi từng ô do Laravel trả về (mã 422)
    const [message, setMessage] = useState('')                           // câu báo lỗi chung trên đầu form
    const [loading, setLoading] = useState(false)                        // true = đang chờ server trả lời
    const [showPassword, setShowPassword] = useState(false)              // true = hiện chữ mật khẩu

    // ----- TÍNH LỖI -----
    // Tính thẳng mỗi lần render (mỗi lần gõ phím values đổi → render lại → tính lại)
    // Không cần useState/useEffect cho errors vì lỗi suy ra được từ values
    const errors = validateForm(loginSchema, values)

    // Lỗi HIỂN THỊ của 1 ô:
    //   - ô đã chạm (touched) và có lỗi client → hiện lỗi client
    //   - không thì hiện lỗi server (nếu có)
    //   - không có gì → '' (không hiện)
    // Nhờ touched mà mới mở trang chưa bị báo đỏ khắp nơi
    const getError = (name) => (touched[name] && errors[name]) || serverErrors[name] || ''

    // ----- KHI GÕ PHÍM -----
    const handleChange = (e) => {
        const { name, value } = e.target                          // name = 'email' hoặc 'password' (thuộc tính name của input)
        setValues((prev) => ({ ...prev, [name]: value }))         // copy các ô cũ, ghi đè ô đang gõ
        setServerErrors((prev) => ({ ...prev, [name]: '' }))      // đã sửa ô này → xoá lỗi server cũ của ô
        setMessage('')                                            // xoá câu báo lỗi chung
    }

    // ----- KHI RỜI KHỎI Ô (bấm ra ngoài / nhấn Tab) -----
    const handleBlur = (e) => {
        const { name } = e.target
        setTouched((prev) => ({ ...prev, [name]: true }))         // đánh dấu ô đã chạm → từ giờ được hiện lỗi
    }

    // ----- KHI BẤM "ĐĂNG NHẬP" (hoặc nhấn Enter) -----
    const handleSubmit = async (e) => {
        e.preventDefault()                                        // chặn trình duyệt tải lại trang (mặc định của form)

        setTouched({ email: true, password: true })               // coi như đã chạm mọi ô → hiện hết lỗi
        if (Object.keys(errors).length > 0) return                // còn lỗi → dừng, KHÔNG gọi API

        setLoading(true)                                          // khoá nút, đổi chữ thành "Đang đăng nhập..."
        setMessage('')

        try {
            // Gửi POST lên Laravel, body là JSON { email, password }
            // await = chờ server trả lời rồi mới chạy dòng dưới
            // Nếu server trả lỗi (4xx, 5xx) thì axios nhảy thẳng xuống catch
            const response = await axios.post(`${API_URL}/auth/authenticate`, values, {
                headers: { Accept: 'application/json' },          // báo Laravel: trả về JSON, đừng trả HTML
            })

            // JSON Laravel trả về: { status, code, data: { user, accessToken }, message }
            // response.data      = cả cục JSON (chữ data của axios)
            // response.data.data = phần "data" bên trong JSON (chữ data của Laravel)
            const { accessToken, user } = response.data.data

            // Lưu vào localStorage: F5 hay tắt trình duyệt vẫn còn
            localStorage.setItem('accessToken', accessToken)
            localStorage.setItem('user', JSON.stringify(user))    // localStorage chỉ lưu chuỗi → đổi object thành chuỗi

            navigate('/dashboard')                                // chuyển sang trang quản trị
        } catch (error) {
            if (!error.response) {
                // Không có phản hồi: Laravel chưa bật, sai địa chỉ API, mất mạng, bị chặn CORS
                setMessage('Không kết nối được tới máy chủ. Vui lòng thử lại.')
            } else if (error.response.status === 422) {
                // 422 = Laravel validate không qua
                // Laravel trả lỗi dạng mảng: { errors: { email: ['câu lỗi'], password: ['câu lỗi'] } }
                const fieldErrors = {}
                for (const field in error.response.data.errors) {
                    fieldErrors[field] = error.response.data.errors[field][0]   // lấy câu lỗi đầu tiên của mỗi ô
                }
                setServerErrors(fieldErrors)                      // hiện dưới từng ô
                setMessage(error.response.data.message)           // hiện câu chung trên đầu form
            } else {
                // Còn lại (chủ yếu là sai email / mật khẩu): hiện câu Laravel gửi về
                setMessage(error.response.data.message || 'Đăng nhập không thành công.')
                setValues((prev) => ({ ...prev, password: '' }))          // xoá mật khẩu để gõ lại
                setTouched((prev) => ({ ...prev, password: false }))      // ô vừa bị xoá, chưa báo "bắt buộc" vội
            }
        } finally {
            setLoading(false)                                     // luôn chạy dù thành công hay lỗi → mở khoá nút
        }
    }

    // Đã đăng nhập rồi (có token) thì không ở trang login nữa → sang dashboard
    // Phải đặt SAU tất cả useState/useNavigate (quy tắc: hook luôn gọi đủ và đúng thứ tự)
    if (localStorage.getItem('accessToken')) {
        return <Navigate to="/dashboard" replace />
    }

    // Class của ô input: có lỗi → viền đỏ, không lỗi → viền xám (focus thì tím)
    const inputClass = (name) =>
        'block w-full rounded-xl border bg-white py-3 pl-11 pr-12 text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:ring-4 ' +
        (getError(name)
            ? 'border-red-500 focus:ring-red-100'
            : 'border-slate-300 focus:border-indigo-500 focusO:ring-indigo-100')

    // ----- GIAO DIỆN -----
    return (
        <div className="min-h-screen bg-slate-50 font-sans">
            <main className="mx-auto flex w-full items-center justify-center px-4 py-12 sm:px-6 lg:w-1/2">
                <div className="w-full max-w-md">

                    {/* Tiêu đề */}
                    <div className="mb-8 text-center lg:text-left">
                        <h2 className="mb-2 text-3xl font-bold tracking-tight text-slate-900">Chào mừng bạn trở lại!</h2>
                        <p className="m-0 text-slate-500">Đăng nhập để tiếp tục vào trang quản trị</p>
                    </div>

                    {/* Khung lỗi chung: message rỗng thì không hiện (điềuKiện && JSX) */}
                    {message && (
                        <div className="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                            {message}
                        </div>
                    )}

                    {/* onSubmit: bấm nút submit HOẶC nhấn Enter đều gọi handleSubmit
                        noValidate: tắt bong bóng báo lỗi mặc định của trình duyệt, chỉ dùng lỗi mình tự viết */}
                    <form className="space-y-5" onSubmit={handleSubmit} noValidate>

                        {/* ===== Ô EMAIL ===== */}
                        <div>
                            {/* htmlFor="email" khớp id="email": bấm vào chữ "Email" thì con trỏ nhảy vào ô */}
                            <label htmlFor="email" className="mb-1.5 block text-sm font-medium text-slate-700">Email</label>
                            <div className="relative">
                                {/* Icon phong bì */}
                                <span className="pointer-events-none absolute inset-y-0 left-0 grid w-11 place-items-center text-slate-400">
                                    <svg className="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={1.8}>
                                        <path strokeLinecap="round" strokeLinejoin="round" d="M3 7l9 6 9-6M5 5h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z" />
                                    </svg>
                                </span>
                                <input
                                    id="email"
                                    type="email"                      // điện thoại hiện bàn phím có sẵn @
                                    name="email"                      // PHẢI trùng tên trong values: handleChange dựa vào nó
                                    autoComplete="email"              // trình duyệt gợi ý email đã lưu
                                    placeholder="Nhập vào email của bạn"
                                    value={values.email}              // ô luôn hiện đúng giá trị trong state (controlled input)
                                    onChange={handleChange}           // gõ phím → cập nhật state
                                    onBlur={handleBlur}               // rời ô → đánh dấu đã chạm
                                    className={inputClass('email')}   // viền đỏ / xám tuỳ có lỗi hay không
                                />
                            </div>
                            {/* Dòng chữ đỏ dưới ô, chỉ hiện khi có lỗi */}
                            {getError('email') && <p className="mt-1.5 text-sm text-red-600">{getError('email')}</p>}
                        </div>

                        {/* ===== Ô MẬT KHẨU ===== */}
                        <div>
                            <label htmlFor="password" className="mb-1.5 block text-sm font-medium text-slate-700">Mật khẩu</label>
                            <div className="relative">
                                {/* Icon ổ khoá */}
                                <span className="pointer-events-none absolute inset-y-0 left-0 grid w-11 place-items-center text-slate-400">
                                    <svg className="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={1.8}>
                                        <path strokeLinecap="round" strokeLinejoin="round" d="M16 11V7a4 4 0 10-8 0v4M6 11h12a1 1 0 011 1v8a1 1 0 01-1 1H6a1 1 0 01-1-1v-8a1 1 0 011-1z" />
                                    </svg>
                                </span>
                                <input
                                    id="password"
                                    type={showPassword ? 'text' : 'password'}   // text = thấy chữ, password = thấy chấm tròn
                                    name="password"
                                    autoComplete="current-password"             // báo trình duyệt đây là mật khẩu đăng nhập
                                    placeholder="••••••"
                                    value={values.password}
                                    onChange={handleChange}
                                    onBlur={handleBlur}
                                    className={inputClass('password')}
                                />
                                {/* Nút con mắt
                                    type="button" RẤT QUAN TRỌNG: nút trong form mặc định là submit, thiếu dòng này bấm mắt là gửi form luôn */}
                                <button
                                    type="button"
                                    onClick={() => setShowPassword(!showPassword)}       // đảo true ↔ false
                                    aria-label={showPassword ? 'Ẩn mật khẩu' : 'Hiện mật khẩu'}
                                    className="absolute inset-y-0 right-0 grid w-12 cursor-pointer place-items-center text-slate-400 hover:text-slate-600"
                                >
                                    {showPassword ? (
                                        // Đang hiện → icon mắt gạch chéo
                                        <svg className="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={1.8}>
                                            <path strokeLinecap="round" strokeLinejoin="round" d="M3 3l18 18M10.6 10.6a2 2 0 002.8 2.8M9.9 5.1A9.8 9.8 0 0112 5c5 0 9 4.5 10 7a13 13 0 01-3.1 4.2M6.6 6.6C4.4 8 2.7 10.2 2 12c1 2.5 5 7 10 7a9.7 9.7 0 005.4-1.6" />
                                        </svg>
                                    ) : (
                                        // Đang ẩn → icon mắt mở
                                        <svg className="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={1.8}>
                                            <path strokeLinecap="round" strokeLinejoin="round" d="M2 12c1-2.5 5-7 10-7s9 4.5 10 7c-1 2.5-5 7-10 7S3 14.5 2 12z" />
                                            <circle cx="12" cy="12" r="3" />
                                        </svg>
                                    )}
                                </button>
                            </div>
                            {getError('password') && <p className="mt-1.5 text-sm text-red-600">{getError('password')}</p>}
                        </div>

                        {/* ===== NÚT ĐĂNG NHẬP =====
                            disabled={loading}: đang gửi thì khoá nút, không bấm 2 lần được
                            disabled:opacity-70: class Tailwind chỉ có tác dụng khi nút bị khoá */}
                        <button
                            type="submit"
                            disabled={loading}
                            className="flex w-full cursor-pointer items-center justify-center rounded-xl bg-linear-to-r from-indigo-600 to-violet-600 px-4 py-3 font-semibold text-white shadow-lg shadow-indigo-500/30 transition hover:from-indigo-500 hover:to-violet-500 focus:outline-none focus:ring-4 focus:ring-indigo-200 disabled:cursor-not-allowed disabled:opacity-70"
                        >
                            {loading ? 'Đang đăng nhập...' : 'Đăng nhập'}
                        </button>
                    </form>
                </div>
            </main>
        </div>
    )
}
