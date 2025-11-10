"use client"

import { useState } from "react"
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from "@/components/ui/card"
import { Badge } from "@/components/ui/badge"
import { Button } from "@/components/ui/button"
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from "@/components/ui/select"
import { Calendar } from "@/components/ui/calendar"
import { Popover, PopoverContent, PopoverTrigger } from "@/components/ui/popover"
import {
  BarChart3,
  CalendarIcon,
  CheckCircle,
  Clock,
  Computer,
  Filter,
  Home,
  Settings,
  Ticket,
  TrendingUp,
  Users,
  Wrench,
  Eye,
} from "lucide-react"
import Link from "next/link"
import { format } from "date-fns"
import { es } from "date-fns/locale"

// Datos simulados
const mockTickets = [
  {
    id: "TK-001234",
    nombre: "Juan Pérez",
    email: "juan.perez@comando.gov",
    comandancia: "Comandancia Norte",
    departamento: "sistemas",
    asunto: "Error en sistema de nómina",
    descripcion: "El sistema no permite generar reportes de nómina",
    prioridad: "alta",
    estado: "pendiente",
    fechaCreacion: new Date("2024-01-15"),
    fechaActualizacion: new Date("2024-01-15"),
  },
  {
    id: "TK-001235",
    nombre: "María González",
    email: "maria.gonzalez@comando.gov",
    comandancia: "Comandancia Sur",
    departamento: "mantenimiento",
    asunto: "Aire acondicionado no funciona",
    descripcion: "El aire acondicionado de la oficina 205 no enciende",
    prioridad: "media",
    estado: "atendido",
    fechaCreacion: new Date("2024-01-14"),
    fechaActualizacion: new Date("2024-01-16"),
  },
  {
    id: "TK-001236",
    nombre: "Carlos Rodríguez",
    email: "carlos.rodriguez@comando.gov",
    comandancia: "Comandancia Este",
    departamento: "pcm",
    asunto: "Solicitud de mejora en proceso",
    descripcion: "Propuesta para optimizar el proceso de documentación",
    prioridad: "baja",
    estado: "cancelado",
    fechaCreacion: new Date("2024-01-13"),
    fechaActualizacion: new Date("2024-01-17"),
  },
  {
    id: "TK-001237",
    nombre: "Ana Martínez",
    email: "ana.martinez@comando.gov",
    comandancia: "Comandancia Oeste",
    departamento: "sistemas",
    asunto: "Problema con impresora de red",
    descripcion: "La impresora HP LaserJet no responde desde la red",
    prioridad: "media",
    estado: "sin_evaluar",
    fechaCreacion: new Date("2024-01-18"),
    fechaActualizacion: new Date("2024-01-18"),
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

export default function AdminDashboard() {
  const [selectedDepartment, setSelectedDepartment] = useState<string>("todos")
  const [selectedEstado, setSelectedEstado] = useState<string>("todos")
  const [dateRange, setDateRange] = useState<{ from?: Date; to?: Date }>({})

  // Filtrar tickets
  const filteredTickets = mockTickets.filter((ticket) => {
    const departmentMatch = selectedDepartment === "todos" || ticket.departamento === selectedDepartment
    const estadoMatch = selectedEstado === "todos" || ticket.estado === selectedEstado
    const dateMatch =
      !dateRange.from ||
      (ticket.fechaCreacion >= dateRange.from && (!dateRange.to || ticket.fechaCreacion <= dateRange.to))

    return departmentMatch && estadoMatch && dateMatch
  })

  // Calcular estadísticas
  const stats = {
    total: filteredTickets.length,
    pendientes: filteredTickets.filter((t) => t.estado === "pendiente").length,
    atendidos: filteredTickets.filter((t) => t.estado === "atendido").length,
    cancelados: filteredTickets.filter((t) => t.estado === "cancelado").length,
    sinEvaluar: filteredTickets.filter((t) => t.estado === "sin_evaluar").length,
    sistemas: filteredTickets.filter((t) => t.departamento === "sistemas").length,
    mantenimiento: filteredTickets.filter((t) => t.departamento === "mantenimiento").length,
    pcm: filteredTickets.filter((t) => t.departamento === "pcm").length,
  }

  const StatCard = ({ title, value, icon: Icon, color, onClick }: any) => (
    <Card className="hover:shadow-lg transition-shadow cursor-pointer" onClick={onClick}>
      <CardContent className="p-6">
        <div className="flex items-center justify-between">
          <div>
            <p className="text-sm font-medium text-gray-600">{title}</p>
            <p className="text-3xl font-bold">{value}</p>
          </div>
          <div className={`p-3 rounded-full ${color}`}>
            <Icon className="h-6 w-6 text-white" />
          </div>
        </div>
      </CardContent>
    </Card>
  )

  return (
    <div className="min-h-screen bg-gray-50">
      {/* Header */}
      <header className="bg-white shadow-sm border-b">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
          <div className="flex justify-between items-center">
            <div className="flex items-center space-x-4">
              <Link href="/">
                <Button variant="outline" size="sm">
                  <Home className="h-4 w-4 mr-2" />
                  Inicio
                </Button>
              </Link>
              <h1 className="text-2xl font-bold text-gray-900">Panel Administrativo</h1>
            </div>
            <Link href="/admin/tickets">
              <Button>
                <Ticket className="h-4 w-4 mr-2" />
                Ver Todos los Tickets
              </Button>
            </Link>
          </div>
        </div>
      </header>

      <div className="max-w-7xl mx-auto p-6">
        {/* Filtros */}
        <Card className="mb-6">
          <CardHeader>
            <CardTitle className="flex items-center">
              <Filter className="h-5 w-5 mr-2" />
              Filtros
            </CardTitle>
          </CardHeader>
          <CardContent>
            <div className="grid md:grid-cols-4 gap-4">
              <div>
                <label className="text-sm font-medium mb-2 block">Departamento</label>
                <Select value={selectedDepartment} onValueChange={setSelectedDepartment}>
                  <SelectTrigger>
                    <SelectValue />
                  </SelectTrigger>
                  <SelectContent>
                    <SelectItem value="todos">Todos los departamentos</SelectItem>
                    <SelectItem value="sistemas">Sistemas</SelectItem>
                    <SelectItem value="mantenimiento">Mantenimiento</SelectItem>
                    <SelectItem value="pcm">PCM</SelectItem>
                  </SelectContent>
                </Select>
              </div>

              <div>
                <label className="text-sm font-medium mb-2 block">Estado</label>
                <Select value={selectedEstado} onValueChange={setSelectedEstado}>
                  <SelectTrigger>
                    <SelectValue />
                  </SelectTrigger>
                  <SelectContent>
                    <SelectItem value="todos">Todos los estados</SelectItem>
                    <SelectItem value="pendiente">Pendientes</SelectItem>
                    <SelectItem value="atendido">Atendidos</SelectItem>
                    <SelectItem value="cancelado">Cancelados</SelectItem>
                    <SelectItem value="sin_evaluar">Sin evaluar</SelectItem>
                  </SelectContent>
                </Select>
              </div>

              <div>
                <label className="text-sm font-medium mb-2 block">Fecha desde</label>
                <Popover>
                  <PopoverTrigger asChild>
                    <Button variant="outline" className="w-full justify-start text-left font-normal bg-transparent">
                      <CalendarIcon className="mr-2 h-4 w-4" />
                      {dateRange.from ? format(dateRange.from, "dd/MM/yyyy", { locale: es }) : "Seleccionar"}
                    </Button>
                  </PopoverTrigger>
                  <PopoverContent className="w-auto p-0">
                    <Calendar
                      mode="single"
                      selected={dateRange.from}
                      onSelect={(date) => setDateRange((prev) => ({ ...prev, from: date }))}
                      initialFocus
                    />
                  </PopoverContent>
                </Popover>
              </div>

              <div>
                <label className="text-sm font-medium mb-2 block">Fecha hasta</label>
                <Popover>
                  <PopoverTrigger asChild>
                    <Button variant="outline" className="w-full justify-start text-left font-normal bg-transparent">
                      <CalendarIcon className="mr-2 h-4 w-4" />
                      {dateRange.to ? format(dateRange.to, "dd/MM/yyyy", { locale: es }) : "Seleccionar"}
                    </Button>
                  </PopoverTrigger>
                  <PopoverContent className="w-auto p-0">
                    <Calendar
                      mode="single"
                      selected={dateRange.to}
                      onSelect={(date) => setDateRange((prev) => ({ ...prev, to: date }))}
                      initialFocus
                    />
                  </PopoverContent>
                </Popover>
              </div>
            </div>
          </CardContent>
        </Card>

        {/* Estadísticas Principales */}
        <div className="mb-8">
          <h2 className="text-xl font-semibold mb-4 flex items-center">
            <BarChart3 className="h-5 w-5 mr-2" />
            Estadísticas Generales
          </h2>
          <div className="grid md:grid-cols-4 gap-6">
            <StatCard
              title="Total de Tickets"
              value={stats.total}
              icon={Ticket}
              color="bg-blue-500"
              onClick={() => (window.location.href = "/admin/tickets")}
            />
            <StatCard
              title="Pendientes"
              value={stats.pendientes}
              icon={Clock}
              color="bg-yellow-500"
              onClick={() => (window.location.href = "/admin/tickets?estado=pendiente")}
            />
            <StatCard
              title="Atendidos"
              value={stats.atendidos}
              icon={CheckCircle}
              color="bg-green-500"
              onClick={() => (window.location.href = "/admin/tickets?estado=atendido")}
            />
            <StatCard
              title="Sin Evaluar"
              value={stats.sinEvaluar}
              icon={Eye}
              color="bg-gray-500"
              onClick={() => (window.location.href = "/admin/tickets?estado=sin_evaluar")}
            />
          </div>
        </div>

        {/* Estadísticas por Departamento */}
        {selectedDepartment === "todos" ? (
          <div className="mb-8">
            <h2 className="text-xl font-semibold mb-4 flex items-center">
              <Users className="h-5 w-5 mr-2" />
              Por Departamento
            </h2>
            <div className="grid md:grid-cols-3 gap-6">
              <StatCard
                title="Sistemas"
                value={stats.sistemas}
                icon={Computer}
                color="bg-blue-500"
                onClick={() => (window.location.href = "/admin/tickets?departamento=sistemas")}
              />
              <StatCard
                title="Mantenimiento"
                value={stats.mantenimiento}
                icon={Wrench}
                color="bg-green-500"
                onClick={() => (window.location.href = "/admin/tickets?departamento=mantenimiento")}
              />
              <StatCard
                title="PCM"
                value={stats.pcm}
                icon={Settings}
                color="bg-purple-500"
                onClick={() => (window.location.href = "/admin/tickets?departamento=pcm")}
              />
            </div>
          </div>
        ) : (
          <div className="mb-8">
            <h2 className="text-xl font-semibold mb-4 flex items-center">
              <Users className="h-5 w-5 mr-2" />
              Departamento Seleccionado
            </h2>
            <div className="grid md:grid-cols-1 gap-6 max-w-md">
              {selectedDepartment === "sistemas" && (
                <StatCard
                  title="Sistemas"
                  value={stats.sistemas}
                  icon={Computer}
                  color="bg-blue-500"
                  onClick={() => (window.location.href = "/admin/tickets?departamento=sistemas")}
                />
              )}
              {selectedDepartment === "mantenimiento" && (
                <StatCard
                  title="Mantenimiento"
                  value={stats.mantenimiento}
                  icon={Wrench}
                  color="bg-green-500"
                  onClick={() => (window.location.href = "/admin/tickets?departamento=mantenimiento")}
                />
              )}
              {selectedDepartment === "pcm" && (
                <StatCard
                  title="PCM"
                  value={stats.pcm}
                  icon={Settings}
                  color="bg-purple-500"
                  onClick={() => (window.location.href = "/admin/tickets?departamento=pcm")}
                />
              )}
            </div>
          </div>
        )}

        {/* Tickets Recientes */}
        <Card>
          <CardHeader>
            <CardTitle className="flex items-center">
              <TrendingUp className="h-5 w-5 mr-2" />
              Tickets Recientes
            </CardTitle>
            <CardDescription>Últimos tickets registrados en el sistema</CardDescription>
          </CardHeader>
          <CardContent>
            <div className="space-y-4">
              {filteredTickets.slice(0, 5).map((ticket) => {
                const dept = departments[ticket.departamento as keyof typeof departments]
                const DeptIcon = dept.icon

                return (
                  <div
                    key={ticket.id}
                    className="flex items-center justify-between p-4 border rounded-lg hover:bg-gray-50"
                  >
                    <div className="flex items-center space-x-4">
                      <div className={`p-2 rounded-full ${dept.color}`}>
                        <DeptIcon className="h-4 w-4 text-white" />
                      </div>
                      <div>
                        <p className="font-medium">{ticket.asunto}</p>
                        <p className="text-sm text-gray-600">
                          {ticket.nombre} - {ticket.comandancia}
                        </p>
                      </div>
                    </div>
                    <div className="flex items-center space-x-2">
                      <Badge
                        className={`${prioridadColors[ticket.prioridad as keyof typeof prioridadColors]} text-white`}
                      >
                        {ticket.prioridad}
                      </Badge>
                      <Badge className={`${estadoColors[ticket.estado as keyof typeof estadoColors]} text-white`}>
                        {ticket.estado.replace("_", " ")}
                      </Badge>
                      <span className="text-sm text-gray-500">
                        {format(ticket.fechaCreacion, "dd/MM/yyyy", { locale: es })}
                      </span>
                    </div>
                  </div>
                )
              })}
            </div>
          </CardContent>
        </Card>
      </div>
    </div>
  )
}
