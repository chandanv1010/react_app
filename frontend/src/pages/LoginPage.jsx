import { useState, useEffect } from "react"
import { rules, validateField } from "../lib/validators"


const loginSchema = {
    email: [
        rules.required('Email bắt buộc phải nhập.'),
        rules.email('Không đúng định dạng Email.')
    ],
    password: [
        rules.required('Mật khẩu bắt buộc phải nhập.')
    ]
}


export default function LoginPage() {
    const [values, setValues] = useState({ email: '', password: '' })
   
    const handleValueChange = (e) => {
        const { name, value } = e.target
        setValues({...values, [name]: value})
    }

    const errors = {
        email: validateField(loginSchema, 'email', values),
        // password: validateField(loginSchema, 'password', values)
    }

    

    return (
        <div className=" bg-slate-50 font-sans">
            <main className="flex w-full mx-auto items-center justify-center px-4 py-12 sm:px-6 lg:w-1/2">
                <div className="w-full max-w-md">
                    <div className="mb-8 text-center lg:text-left">
                        <div className="
                            mx-auto 
                            mb-6 
                            grid 
                            size-12 
                            place-items-center 
                            rounded-2xl bg-linear-to-br 
                            from-indigo-600 
                            to-fuchsia-600
                            text-xl
                            font-bold
                            text-white
                            shadow-lg
                            shadow-indigo-500/30
                            lg:hidden
                        ">R</div>
                        <h2 className="text-3xl font-bold tracking-tight text-slate-900 mb-2">Chào mừng bạn trả lại!</h2>
                        <p className="m-0 text-slate-500">Đăng nhập để tiếp tục vào trang quản trị</p>
                    </div>
                    <form className="space-y-5">
                        <div>
                            <label htmlFor="email" className="mb-1.5 block text-sm font-medium text-slate-700">Email</label>
                            <div className="relative">
                                <span className="absolute inset-y-0 top-3.75 left-0 pointer-events-none place-items-center text-slate-400 w-11">
                                    <svg className="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={1.8}>
                                        <path strokeLinecap="round" strokeLinejoin="round" d="M3 7l9 6 9-6M5 5h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z" />
                                    </svg>
                                </span>
                                <input 
                                    id="email"
                                    type="email"
                                    autoComplete="email"
                                    name="email"
                                    placeholder="Nhập vào email của bạn"
                                    className="
                                    block 
                                    w-full 
                                    rounded-xl 
                                    border 
                                    border-slate-300 
                                    bg-white
                                    py-3 
                                    pl-11 
                                    pr-4 
                                    text-slate-900 
                                    shadow-sm 
                                    outline-none 
                                    transition 
                                    placeholder:text-slate-400 
                                    focus:border-indigo-500 
                                    focus:ring-indigo-100
                                    "
                                    onChange={handleValueChange}
                                />
                            </div>
                        </div>
                        <div>
                            <label htmlFor="password" className="mb-1.5 block text-sm font-medium text-slate-700">Mật khẩu</label>
                            <div className="relative">
                                <span className="absolute inset-y-0 top-3.75 left-0 pointer-events-none place-items-center text-slate-400 w-11">
                                    <svg className="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={1.8}>
                                        <path strokeLinecap="round" strokeLinejoin="round" d="M16 11V7a4 4 0 10-8 0v4M6 11h12a1 1 0 011 1v8a1 1 0 01-1 1H6a1 1 0 01-1-1v-8a1 1 0 011-1z" />
                                    </svg>
                                </span>
                                <input 
                                    id="password"
                                    type="password"
                                    autoComplete="current-password"
                                    name="password"
                                    placeholder="*******"
                                    className="
                                    block 
                                    w-full 
                                    rounded-xl 
                                    border 
                                    border-slate-300 
                                    bg-white
                                    py-3 
                                    pl-11 
                                    pr-4 
                                    text-slate-900 
                                    shadow-sm 
                                    outline-none 
                                    transition 
                                    placeholder:text-slate-400 
                                    focus:border-indigo-500 
                                    focus:ring-indigo-100
                                    "
                                    onChange={handleValueChange}
                                />
                                 <button
                                    type="button"
                                    className="absolute inset-y-0 right-0 grid w-12 place-items-center text-slate-400 hover:text-slate-600"
                                >
                                    <svg className="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={1.8}>
                                        <path strokeLinecap="round" strokeLinejoin="round" d="M2 12c1-2.5 5-7 10-7s9 4.5 10 7c-1 2.5-5 7-10 7S3 14.5 2 12z" />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <button
                            type="submit"
                            className="
                                flex 
                                w-full 
                                items-center 
                                justify-center 
                                gap-2 
                                rounded-xl 
                                bg-linear-to-r 
                                from-indigo-600 
                                to-violet-600 
                                px-4 
                                py-3 
                                font-semibold 
                                text-white 
                                shadow-lg 
                                shadow-indigo-500/30 
                                transition h
                                over:from-indigo-500 
                                hover:to-violet-500 
                                focus:outline-none 
                                focus:ring-4 
                                focus:ring-indigo-200 
                                active:scale-[.99] 
                                disabled:cursor-not-allowed 
                                disabled:opacity-70
                                cursor-pointer
                            "
                            >
                                Đăng nhập
                            </button>
                       
                    </form>
                </div>
            </main>
        </div>
    )


}