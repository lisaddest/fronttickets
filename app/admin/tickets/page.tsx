"use client"

import { useState, useEffect } from "react"
import { Card, CardContent, CardHeader, CardTitle } from "@/components/ui/card"
import { Badge } from "@/components/ui/badge"
import { Button } from "@/components/ui/button"
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from "@/components/ui/select"
import { Input } from "@/components/ui/input"
import { Computer, Filter, Home, Search, Settings, Wrench, Eye, Edit, Trash2 } from "lucide-react"
import Link from "next/link"
import { format } from "date-fns"
import { es } from "date-fns/locale"

// Datos simulados (mismos que en el dashboard)
const mockTickets = [
  {
    id: "TK-001234",
    nombre: "Juan Pérez",
    email: "juan.perez@comando.gov",
    telefono: "555-0123",
    comandancia: "Comandancia Norte",
    departamento: "sistemas",
    asunto: "Error en sistema de nómina",
    descripcion: "El sistema no permite generar reportes de nómina del mes actual. Error 500 al intentar acceder.",
    prioridad: "alta",
    estado: "pendiente",
    fechaCreacion: new Date("2024-01-15"),
    fechaActualizacion: new Date("2024-01-15"),
  },
  {
    id: "TK-001235",
    nombre: "María González",
    email: "maria.gonzalez@comando.gov",
    telefono: "555-0124",
    comandancia: "Comandancia Sur",
    departamento: "mantenimiento",
    asunto: "Aire acondicionado no funciona",
    descripcion: "El aire acondicionado de la oficina 205 no enciende desde ayer. Temperatura ambiente muy alta.",
    prioridad: "media",
    estado: "atendido",
    fechaCreacion: new Date("2024-01-14"),
    fechaActualizacion: new Date("2024-01-16"),
  },
  {
    id: "TK-001236",
    nombre: "Carlos Rodríguez",
    email: "carlos.rodriguez@comando.gov",
    telefono: "555-0125",
    comandancia: "Comandancia Este",
    departamento: "pcm",
    asunto: "Solicitud de mejora en proceso",
    descripcion: "Propuesta para optimizar el proceso de documentación mediante digitalización completa.",
    prioridad: "baja",
    estado: "cancelado",
    fechaCreacion: new Date("2024-01-13"),
    fechaActualizacion: new Date("2024-01-17"),
  },
  {
    id: "TK-001237",
    nombre: "Ana Martínez",
    email: "ana.martinez@comando.gov",
    telefono: "555-0126",
    comandancia: "Comandancia Oeste",
    departamento: "sistemas",
    asunto: "Problema con impresora de red",
    descripcion: "La impresora HP LaserJet no responde desde la red. No aparece en dispositivos disponibles.",
    prioridad: "media",
    estado: "sin_evaluar",
    fechaCreacion: new Date("2024-01-18"),
    fechaActualizacion: new Date("2024-01-18"),
  },
  {
    id: "TK-001238",
    nombre: "Luis Hernández",
    email: "luis.hernandez@comando.gov",
    telefono: "555-0127",
    comandancia: "Comandancia Central",
    departamento: "mantenimiento",
    asunto: "Falla en sistema eléctrico",
    descripcion: "Cortes intermitentes de energía en el segundo piso del edificio principal.",
    prioridad: "urgente",
    estado: "pendiente",
    fechaCreacion: new Date("2024-01-19"),
    fechaActualizacion: new Date("2024-01-19"),
  },
]

const departments = {
  sistemas: { name: "Sistemas", icon: Computer, color: "bg-blue-500" },
  mantenimiento: { name: "Mantenimiento", icon: Wrench, color: "bg-green-500" },
  pcm: { name: "PCM", icon: Settings, color: "bg-purple-500" },
}

const estadoColors = {
  pendiente: "bg-yellow-500",
  atendido: "bg-green-500",
  cancelado: "bg-red-500",
  sin_evaluar: "bg-gray-500",
}

const prioridadColors = {
  baja: "bg-blue-500",
  media: "bg-yellow-500",
  alta: "bg-orange-500",
  urgente: "bg-red-500",
}

export default function TicketsPage() {
  const [tickets, setTickets] = useState(mockTickets)
  const [filteredTickets, setFilteredTickets] = useState(mockTickets)
  const [searchTerm, setSearchTerm] = useState("")
  const [selectedDepartment, setSelectedDepartment] = useState("todos")
  const [selectedEstado, setSelectedEstado] = useState("todos")
  const [selectedComandancia, setSelectedComandancia] = useState("todos")
  const [sortBy, setSortBy] = useState("fecha")
  const [sortOrder, setSortOrder] = useState<"asc" | "desc">("desc")

  // Obtener comandancias únicas
  const comandancias = Array.from(new Set(tickets.map((t) => t.comandancia)))

  // Filtrar y ordenar tickets
  useEffect(() => {
    const filtered = tickets.filter((ticket) => {
      const searchMatch =
        searchTerm === "" ||
        ticket.asunto.toLowerCase().includes(searchTerm.toLowerCase()) ||
        ticket.nombre.toLowerCase().includes(searchTerm.toLowerCase()) ||
        ticket.id.toLowerCase().includes(searchTerm.toLowerCase())

      const departmentMatch = selectedDepartment === "todos" || ticket.departamento === selectedDepartment
      const estadoMatch = selectedEstado === "todos" || ticket.estado === selectedEstado
      const comandanciaMatch = selectedComandancia === "todos" || ticket.comandancia === selectedComandancia

      return searchMatch && departmentMatch && estadoMatch && comandanciaMatch
    })

    // Ordenar
    filtered.sort((a, b) => {
      let aValue, bValue

      switch (sortBy) {
        case "fecha":
          aValue = a.fechaCreacion.getTime()
          bValue = b.fechaCreacion.getTime()
          break
        case "prioridad":
          const prioridadOrder = { urgente: 4, alta: 3, media: 2, baja: 1 }
          aValue = prioridadOrder[a.prioridad as keyof typeof prioridadOrder]
          bValue = prioridadOrder[b.prioridad as keyof typeof prioridadOrder]
          break
        case "estado":
          aValue = a.estado
          bValue = b.estado
          break
        default:
          aValue = a.asunto
          bValue = b.asunto
      }

      if (sortOrder === "asc") {
        return aValue > bValue ? 1 : -1
      } else {
        return aValue < bValue ? 1 : -1
      }
    })

    setFilteredTickets(filtered)
  }, [tickets, searchTerm, selectedDepartment, selectedEstado, selectedComandancia, sortBy, sortOrder])

  // Leer parámetros de URL para filtros automáticos
  useEffect(() => {
    const urlParams = new URLSearchParams(window.location.search)
    const departamento = urlParams.get("departamento")
    const estado = urlParams.get("estado")

    if (departamento) setSelectedDepartment(departamento)
    if (estado) setSelectedEstado(estado)
  }, [])

  const handleEstadoChange = (ticketId: string, newEstado: string) => {
    setTickets((prev) =>
      prev.map((ticket) =>
        ticket.id === ticketId ? { ...ticket, estado: newEstado, fechaActualizacion: new Date() } : ticket,
      ),
    )
  }

  const toggleSort = (field: string) => {
    if (sortBy === field) {
      setSortOrder(sortOrder === "asc" ? "desc" : "asc")
    } else {
      setSortBy(field)
      setSortOrder("desc")
    }
  }

  return (
    <div className="min-h-screen bg-gray-50">
      {/* Header */}
      <header className="bg-white shadow-sm border-b">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
          <div className="flex justify-between items-center">
            <div className="flex items-center space-x-4">
              <Link href="/admin">
                <Button variant="outline" size="sm">
                  <Home className="h-4 w-4 mr-2" />
                  Dashboard
                </Button>
              </Link>
              <h1 className="text-2xl font-bold text-gray-900">Gestión de Tickets</h1>
            </div>
            <div className="text-sm text-gray-600">
              {filteredTickets.length} de {tickets.length} tickets
            </div>
          </div>
        </div>
      </header>

      <div className="max-w-7xl mx-auto p-6">
        {/* Filtros y Búsqueda */}
        <Card className="mb-6">
          <CardHeader>
            <CardTitle className="flex items-center">
              <Filter className="h-5 w-5 mr-2" />
              Filtros y Búsqueda
            </CardTitle>
          </CardHeader>
          <CardContent>
            <div className="grid md:grid-cols-5 gap-4 mb-4">
              <div className="relative">
                <Search className="absolute left-3 top-3 h-4 w-4 text-gray-400" />
                <Input
                  placeholder="Buscar tickets..."
                  value={searchTerm}
                  onChange={(e) => setSearchTerm(e.target.value)}
                  className="pl-10"
                />
              </div>

              <Select value={selectedDepartment} onValueChange={setSelectedDepartment}>
                <SelectTrigger>
                  <SelectValue placeholder="Departamento" />
                </SelectTrigger>
                <SelectContent>
                  <SelectItem value="todos">Todos</SelectItem>
                  <SelectItem value="sistemas">Sistemas</SelectItem>
                  <SelectItem value="mantenimiento">Mantenimiento</SelectItem>
                  <SelectItem value="pcm">PCM</SelectItem>
                </SelectContent>
              </Select>

              <Select value={selectedEstado} onValueChange={setSelectedEstado}>
                <SelectTrigger>
                  <SelectValue placeholder="Estado" />
                </SelectTrigger>
                <SelectContent>
                  <SelectItem value="todos">Todos</SelectItem>
                  <SelectItem value="sin_evaluar">Sin evaluar</SelectItem>
                  <SelectItem value="pendiente">Pendientes</SelectItem>
                  <SelectItem value="atendido">Atendidos</SelectItem>
                  <SelectItem value="cancelado">Cancelados</SelectItem>
                </SelectContent>
              </Select>

              <Select value={selectedComandancia} onValueChange={setSelectedComandancia}>
                <SelectTrigger>
                  <SelectValue placeholder="Comandancia" />
                </SelectTrigger>
                <SelectContent>
                  <SelectItem value="todos">Todas</SelectItem>
                  {comandancias.map((comandancia) => (
                    <SelectItem key={comandancia} value={comandancia}>
                      {comandancia}
                    </SelectItem>
                  ))}
                </SelectContent>
              </Select>

              <Select value={sortBy} onValueChange={setSortBy}>
                <SelectTrigger>
                  <SelectValue placeholder="Ordenar por" />
                </SelectTrigger>
                <SelectContent>
                  <SelectItem value="fecha">Fecha</SelectItem>
                  <SelectItem value="prioridad">Prioridad</SelectItem>
                  <SelectItem value="estado">Estado</SelectItem>
                  <SelectItem value="asunto">Asunto</SelectItem>
                </SelectContent>
              </Select>
            </div>
          </CardContent>
        </Card>

        {/* Lista de Tickets */}
        <div className="space-y-4">
          {filteredTickets.map((ticket) => {
            const dept = departments[ticket.departamento as keyof typeof departments]
            const DeptIcon = dept.icon

            return (
              <Card key={ticket.id} className="hover:shadow-lg transition-shadow">
                <CardContent className="p-6">
                  <div className="flex items-start justify-between">
                    <div className="flex items-start space-x-4 flex-1">
                      <div className={`p-3 rounded-full ${dept.color} flex-shrink-0`}>
                        <DeptIcon className="h-5 w-5 text-white" />
                      </div>

                      <div className="flex-1 min-w-0">
                        <div className="flex items-center space-x-2 mb-2">
                          <h3 className="font-semibold text-lg">{ticket.asunto}</h3>
                          <Badge variant="outline" className="text-xs">
                            {ticket.id}
                          </Badge>
                        </div>

                        <p className="text-gray-600 mb-3 line-clamp-2">{ticket.descripcion}</p>

                        <div className="grid md:grid-cols-2 gap-4 text-sm text-gray-600">
                          <div>
                            <p>
                              <strong>Solicitante:</strong> {ticket.nombre}
                            </p>
                            <p>
                              <strong>Email:</strong> {ticket.email}
                            </p>
                            {ticket.telefono && (
                              <p>
                                <strong>Teléfono:</strong> {ticket.telefono}
                              </p>
                            )}
                          </div>
                          <div>
                            <p>
                              <strong>Comandancia:</strong> {ticket.comandancia}
                            </p>
                            <p>
                              <strong>Departamento:</strong> {dept.name}
                            </p>
                            <p>
                              <strong>Creado:</strong>{" "}
                              {format(ticket.fechaCreacion, "dd/MM/yyyy HH:mm", { locale: es })}
                            </p>
                          </div>
                        </div>
                      </div>
                    </div>

                    <div className="flex flex-col items-end space-y-2 ml-4">
                      <div className="flex space-x-2">
                        <Badge
                          className={`${prioridadColors[ticket.prioridad as keyof typeof prioridadColors]} text-white`}
                        >
                          {ticket.prioridad}
                        </Badge>
                        <Select value={ticket.estado} onValueChange={(value) => handleEstadoChange(ticket.id, value)}>
                          <SelectTrigger className="w-32">
                            <Badge
                              className={`${estadoColors[ticket.estado as keyof typeof estadoColors]} text-white border-0`}
                            >
                              {ticket.estado.replace("_", " ")}
                            </Badge>
                          </SelectTrigger>
                          <SelectContent>
                            <SelectItem value="sin_evaluar">Sin evaluar</SelectItem>
                            <SelectItem value="pendiente">Pendiente</SelectItem>
                            <SelectItem value="atendido">Atendido</SelectItem>
                            <SelectItem value="cancelado">Cancelado</SelectItem>
                          </SelectContent>
                        </Select>
                      </div>

                      <div className="flex space-x-1">
                        <Button size="sm" variant="outline">
                          <Eye className="h-4 w-4" />
                        </Button>
                        <Button size="sm" variant="outline">
                          <Edit className="h-4 w-4" />
                        </Button>
                        <Button size="sm" variant="outline" className="text-red-600 hover:text-red-700 bg-transparent">
                          <Trash2 className="h-4 w-4" />
                        </Button>
                      </div>
                    </div>
                  </div>
                </CardContent>
              </Card>
            )
          })}
        </div>

        {filteredTickets.length === 0 && (
          <Card>
            <CardContent className="text-center py-12">
              <p className="text-gray-500 text-lg">No se encontraron tickets con los filtros aplicados</p>
            </CardContent>
          </Card>
        )}
      </div>
    </div>
  )
}
