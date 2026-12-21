export type User = {
  id: number
  email: string
  name: string
  role: string
}

export async function login(email: string, password: string): Promise<User> {
  const response = await fetch('/api/login', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ email, password }),
  })

  const data = await response.json()

  if (!response.ok) {
    throw new Error(data.error ?? 'Something went wrong')
  }

  return data
}