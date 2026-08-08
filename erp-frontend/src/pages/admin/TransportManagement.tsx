import React, { useState, useEffect } from 'react';
import { toast } from 'react-toastify';
import DataTable from '../../components/common/DataTable';
import Modal from '../../components/common/Modal';
import { transportService } from '../../services/transport';

const TransportManagement: React.FC = () => {
  const [vehicles, setVehicles] = useState<any[]>([]);
  const [routes, setRoutes] = useState<any[]>([]);
  const [loading, setLoading] = useState(true);
  const [showVehicleModal, setShowVehicleModal] = useState(false);
  const [showRouteModal, setShowRouteModal] = useState(false);
  const [vehicleForm, setVehicleForm] = useState<any>({});
  const [routeForm, setRouteForm] = useState<any>({});

  useEffect(() => {
    Promise.all([transportService.getAllVehicles(), transportService.getAllRoutes()]).then(([v, r]) => {
      setVehicles(v.data?.data || []);
      setRoutes(r.data?.data || []);
      setLoading(false);
    }).catch(() => setLoading(false));
  }, []);

  return (
    <div>
      <h2 className="text-2xl font-bold text-gray-800 mb-6">Transport Management</h2>
      <div className="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div className="card">
          <div className="flex items-center justify-between mb-4">
            <h3 className="text-lg font-semibold">Vehicles</h3>
            <button onClick={() => { setVehicleForm({}); setShowVehicleModal(true); }} className="btn-primary text-sm">+ Add Vehicle</button>
          </div>
          <DataTable columns={[
            { key: 'vehicleNo', label: 'Vehicle No.' },
            { key: 'model', label: 'Model' },
            { key: 'capacity', label: 'Capacity' },
            { key: 'driverName', label: 'Driver' },
            { key: 'driverContact', label: 'Driver Contact' },
          ]} data={vehicles} loading={loading} actions={(row) => (
            <div className="flex gap-2 justify-end">
              <button onClick={() => { setVehicleForm(row); setShowVehicleModal(true); }} className="text-primary-500 text-sm">✏️</button>
              <button onClick={async () => { await transportService.deleteVehicle(row.id); toast.success('Deleted'); }} className="text-red-500 text-sm">🗑️</button>
            </div>
          )} />
        </div>

        <div className="card">
          <div className="flex items-center justify-between mb-4">
            <h3 className="text-lg font-semibold">Routes</h3>
            <button onClick={() => { setRouteForm({}); setShowRouteModal(true); }} className="btn-primary text-sm">+ Add Route</button>
          </div>
          <DataTable columns={[
            { key: 'title', label: 'Route Title' },
            { key: 'fare', label: 'Fare', render: (v: number) => `₹${v?.toLocaleString()}` },
            { key: 'noOfStudents', label: 'Students' },
          ]} data={routes} loading={loading} actions={(row) => (
            <div className="flex gap-2 justify-end">
              <button onClick={() => { setRouteForm(row); setShowRouteModal(true); }} className="text-primary-500 text-sm">✏️</button>
              <button onClick={async () => { await transportService.deleteRoute(row.id); toast.success('Deleted'); }} className="text-red-500 text-sm">🗑️</button>
            </div>
          )} />
        </div>
      </div>

      <Modal isOpen={showVehicleModal} onClose={() => setShowVehicleModal(false)} title="Vehicle" size="md">
        <form onSubmit={async (e) => { e.preventDefault(); try { if (vehicleForm.id) await transportService.updateVehicle(vehicleForm.id, vehicleForm); else await transportService.createVehicle(vehicleForm); toast.success('Saved'); setShowVehicleModal(false); } catch { toast.error('Failed'); } }} className="space-y-4">
          <div className="grid grid-cols-2 gap-4">
            <div><label className="form-label">Vehicle No.</label><input className="form-input" value={vehicleForm.vehicleNo || ''} onChange={(e) => setVehicleForm({...vehicleForm, vehicleNo: e.target.value})} required /></div>
            <div><label className="form-label">Model</label><input className="form-input" value={vehicleForm.model || ''} onChange={(e) => setVehicleForm({...vehicleForm, model: e.target.value})} /></div>
          </div>
          <div className="grid grid-cols-2 gap-4">
            <div><label className="form-label">Capacity</label><input type="number" className="form-input" value={vehicleForm.capacity || ''} onChange={(e) => setVehicleForm({...vehicleForm, capacity: Number(e.target.value)})} /></div>
            <div><label className="form-label">Year</label><input className="form-input" value={vehicleForm.year || ''} onChange={(e) => setVehicleForm({...vehicleForm, year: e.target.value})} /></div>
          </div>
          <div className="grid grid-cols-2 gap-4">
            <div><label className="form-label">Driver Name</label><input className="form-input" value={vehicleForm.driverName || ''} onChange={(e) => setVehicleForm({...vehicleForm, driverName: e.target.value})} /></div>
            <div><label className="form-label">Driver Contact</label><input className="form-input" value={vehicleForm.driverContact || ''} onChange={(e) => setVehicleForm({...vehicleForm, driverContact: e.target.value})} /></div>
          </div>
          <div className="flex justify-end gap-3"><button type="button" onClick={() => setShowVehicleModal(false)} className="btn-secondary">Cancel</button><button type="submit" className="btn-primary">Save</button></div>
        </form>
      </Modal>

      <Modal isOpen={showRouteModal} onClose={() => setShowRouteModal(false)} title="Route" size="sm">
        <form onSubmit={async (e) => { e.preventDefault(); try { if (routeForm.id) await transportService.updateRoute(routeForm.id, routeForm); else await transportService.createRoute(routeForm); toast.success('Saved'); setShowRouteModal(false); } catch { toast.error('Failed'); } }} className="space-y-4">
          <div><label className="form-label">Route Title</label><input className="form-input" value={routeForm.title || ''} onChange={(e) => setRouteForm({...routeForm, title: e.target.value})} required /></div>
          <div><label className="form-label">Fare</label><input type="number" className="form-input" value={routeForm.fare || ''} onChange={(e) => setRouteForm({...routeForm, fare: Number(e.target.value)})} /></div>
          <div className="flex justify-end gap-3"><button type="button" onClick={() => setShowRouteModal(false)} className="btn-secondary">Cancel</button><button type="submit" className="btn-primary">Save</button></div>
        </form>
      </Modal>
    </div>
  );
};

export default TransportManagement;
