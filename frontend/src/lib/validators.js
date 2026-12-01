export const EMAIL_RE = /^[^\s@]+@[^\s@]+\.[^\s@]+$/; 
const str = (v) => (v == null ? '' : String(v)) 


export const rules = {
    required: (msg) => (v) => (str(v).trim() ? '' : msg),
    email:  (msg) => (v) => (!str(v) || EMAIL_RE.test(str(v).trim()) ? '' : msg),

}

// const loginSchema = {
//     email: [
//         rules.required('Email bắt buộc phải nhập.'),
//         rules.email('Không đúng định dạng Email')
//     ],
//     password: [
//         rules.required('Mật khẩu bắt buộc phải nhập.')
//     ]
// }



// 'email'
// { email: '', password: '' }
// email: [
//     rules.required('Email bắt buộc phải nhập.'),
//     rules.email('Không đúng định dạng Email')
// ],


export function validateField(schema, name, values) {
    for(const rule of schema[name] || []){
        console.log(schema[name]);
        
        const error = rule(values[name], values)
        if(error) return error
    }
    return ''
}


/**
 * 
 * 
 * 
 * 
 * 
 * 
 * 
 * 
 */



// const loginSchema = {
//     email: [
//         rules.required('Email bắt buộc phải nhập.'),
//         rules.email('Không đúng định dạng Email')
//     ],
//     password: [
//         rules.required('Mật khẩu bắt buộc phải nhập.')
//     ]
// }
