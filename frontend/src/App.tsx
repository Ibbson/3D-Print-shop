import { useState } from 'react'
import LoginForm from './LoginForm'
import type { User } from './api'

export default function App() {
  const [user, setUser] = useState<User | null>(null)

  return (
    <main>
      <h1>3D Print Shop</h1>

      {user ? (
        <p>
          Logged in as {user.name} ({user.role})
        </p>
      ) : (
        <LoginForm onLogin={setUser} />
      )}
    </main>
  )
}