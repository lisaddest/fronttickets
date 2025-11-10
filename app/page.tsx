"use client"

import type React from "react"

import { useState } from "react"
import { Button } from "@/components/ui/button"
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from "@/components/ui/card"
import { Input } from "@/components/ui/input"
import { Label } from "@/components/ui/label"
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from "@/components/ui/select"
import { Textarea } from "@/components/ui/textarea"
import { Badge } from "@/components/ui/badge"
import { CheckCircle, Computer, Settings, Wrench } from "lucide-react"
import Link from "next/link"

const departments = [
  { id: "sistemas", name: "Sistemas", icon: Computer, color: "bg-blue-500" },
  { id: "mantenimiento", name: "Mantenimiento", icon: Wrench, color: "bg-green-500" },
  { id: "pcm", name: "PCM", icon: Settings, color: "bg-purple-500" },
]

const comandancias = [
  "Comandancia General",
  "Comandancia Norte",
  "Comandancia Sur",
  "Comandancia Este",
  "Comandancia Oeste",
  "Comandancia Central",
]

export default function HomePage() {
  const [formData, setFormData] = useState({
    nombre: "",
    email: "",
    telefono: "",
    comandancia: "",
    departamento: "",
    asunto: "",
    descripcion: "",
    prioridad: "media",
  })
  const [isSubmitted, setIsSubmitted] = useState(false)
  const [ticketNumber, setTicketNumber] = useState("")

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault()

    // Generar número de ticket
    const ticketNum = `TK-${Date.now().toString().slice(-6)}`
    setTicketNumber(ticketNum)

    // Simular envío del ticket
    console.log("Ticket creado:", { ...formData, ticketNumber: ticketNum })
    setIsSubmitted(true)

    // Reset form después de 3 segundos
    setTimeout(() => {
      setIsSubmitted(false)
      setFormData({
        nombre: "",
        email: "",
        telefono: "",
        comandancia: "",
        departamento: "",
        asunto: "",
        descripcion: "",
        prioridad: "media",
      })
    }, 3000)
  }

  const handleInputChange = (field: string, value: string) => {
    setFormData((prev) => ({ ...prev, [field]: value }))
  }

  if (isSubmitted) {
    return (
      <div className="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 flex items-center justify-center p-4">
        <Card className="w-full max-w-md text-center">
          <CardContent className="pt-6">
            <CheckCircle className="h-16 w-16 text-green-500 mx-auto mb-4" />
            <h2 className="text-2xl font-bold text-green-700 mb-2">¡Ticket Creado!</h2>
            <p className="text-gray-600 mb-4">Tu ticket ha sido registrado exitosamente</p>
            <Badge variant="outline" className="text-lg px-4 py-2">
              #{ticketNumber}
            </Badge>
            <p className="text-sm text-gray-500 mt-4">Recibirás una respuesta pronto en tu email</p>
          </CardContent>
        </Card>
      </div>
    )
  }

  return (
    <div className="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100">
      {/* Header */}
      <header className="bg-white shadow-sm border-b">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
          <div className="flex justify-between items-center">
            <h1 className="text-2xl font-bold text-gray-900">Sistema de Tickets</h1>
            <Link href="/admin">
              <Button variant="outline">Panel Administrativo</Button>
            </Link>
          </div>
        </div>
      </header>

      <div className="max-w-4xl mx-auto p-6">
        {/* Departamentos */}
        <div className="grid md:grid-cols-3 gap-6 mb-8">
          {departments.map((dept) => {
            const Icon = dept.icon
            return (
              <Card key={dept.id} className="hover:shadow-lg transition-shadow">
                <CardHeader className="text-center">
                  <div className={`w-16 h-16 ${dept.color} rounded-full flex items-center justify-center mx-auto mb-4`}>
                    <Icon className="h-8 w-8 text-white" />
                  </div>
                  <CardTitle>{dept.name}</CardTitle>
                  <CardDescription>
                    {dept.id === "sistemas" && "Problemas de software, hardware y redes"}
                    {dept.id === "mantenimiento" && "Reparaciones y mantenimiento de equipos"}
                    {dept.id === "pcm" && "Gestión de procesos y mejora continua"}
                  </CardDescription>
                </CardHeader>
              </Card>
            )
          })}
        </div>

        {/* Formulario */}
        <Card>
          <CardHeader>
            <CardTitle>Crear Nuevo Ticket</CardTitle>
            <CardDescription>Completa el formulario para reportar tu problema o solicitud</CardDescription>
          </CardHeader>
          <CardContent>
            <form onSubmit={handleSubmit} className="space-y-6">
              <div className="grid md:grid-cols-2 gap-4">
                <div className="space-y-2">
                  <Label htmlFor="nombre">Nombre Completo *</Label>
                  <Input
                    id="nombre"
                    value={formData.nombre}
                    onChange={(e) => handleInputChange("nombre", e.target.value)}
                    required
                  />
                </div>
                <div className="space-y-2">
                  <Label htmlFor="email">Email *</Label>
                  <Input
                    id="email"
                    type="email"
                    value={formData.email}
                    onChange={(e) => handleInputChange("email", e.target.value)}
                    required
                  />
                </div>
              </div>

              <div className="grid md:grid-cols-2 gap-4">
                <div className="space-y-2">
                  <Label htmlFor="telefono">Teléfono</Label>
                  <Input
                    id="telefono"
                    value={formData.telefono}
                    onChange={(e) => handleInputChange("telefono", e.target.value)}
                  />
                </div>
                <div className="space-y-2">
                  <Label htmlFor="comandancia">Comandancia *</Label>
                  <Select
                    value={formData.comandancia}
                    onValueChange={(value) => handleInputChange("comandancia", value)}
                  >
                    <SelectTrigger>
                      <SelectValue placeholder="Selecciona tu comandancia" />
                    </SelectTrigger>
                    <SelectContent>
                      {comandancias.map((comandancia) => (
                        <SelectItem key={comandancia} value={comandancia}>
                          {comandancia}
                        </SelectItem>
                      ))}
                    </SelectContent>
                  </Select>
                </div>
              </div>

              <div className="grid md:grid-cols-2 gap-4">
                <div className="space-y-2">
                  <Label htmlFor="departamento">Departamento *</Label>
                  <Select
                    value={formData.departamento}
                    onValueChange={(value) => handleInputChange("departamento", value)}
                  >
                    <SelectTrigger>
                      <SelectValue placeholder="Selecciona el departamento" />
                    </SelectTrigger>
                    <SelectContent>
                      {departments.map((dept) => (
                        <SelectItem key={dept.id} value={dept.id}>
                          {dept.name}
                        </SelectItem>
                      ))}
                    </SelectContent>
                  </Select>
                </div>
                <div className="space-y-2">
                  <Label htmlFor="prioridad">Prioridad</Label>
                  <Select value={formData.prioridad} onValueChange={(value) => handleInputChange("prioridad", value)}>
                    <SelectTrigger>
                      <SelectValue />
                    </SelectTrigger>
                    <SelectContent>
                      <SelectItem value="baja">Baja</SelectItem>
                      <SelectItem value="media">Media</SelectItem>
                      <SelectItem value="alta">Alta</SelectItem>
                      <SelectItem value="urgente">Urgente</SelectItem>
                    </SelectContent>
                  </Select>
                </div>
              </div>

              <div className="space-y-2">
                <Label htmlFor="asunto">Asunto *</Label>
                <Input
                  id="asunto"
                  value={formData.asunto}
                  onChange={(e) => handleInputChange("asunto", e.target.value)}
                  placeholder="Describe brevemente el problema"
                  required
                />
              </div>

              <div className="space-y-2">
                <Label htmlFor="descripcion">Descripción Detallada *</Label>
                <Textarea
                  id="descripcion"
                  value={formData.descripcion}
                  onChange={(e) => handleInputChange("descripcion", e.target.value)}
                  placeholder="Proporciona todos los detalles posibles sobre el problema..."
                  className="min-h-[120px]"
                  required
                />
              </div>

              <Button type="submit" className="w-full" size="lg">
                Crear Ticket
              </Button>
            </form>
          </CardContent>
        </Card>
      </div>
    </div>
  )
}
