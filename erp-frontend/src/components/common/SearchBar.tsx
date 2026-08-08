import React, { useState } from 'react';

interface SearchBarProps {
  placeholder?: string;
  onSearch: (query: string) => void;
  filters?: { label: string; options: { value: string; label: string }[] }[];
}

const SearchBar: React.FC<SearchBarProps> = ({ placeholder = 'Search...', onSearch, filters }) => {
  const [query, setQuery] = useState('');
  const [filterValues, setFilterValues] = useState<Record<string, string>>({});

  const handleSearch = () => onSearch(query);

  return (
    <div className="flex flex-wrap items-center gap-3 mb-4">
      <div className="relative flex-1 min-w-[200px]">
        <input
          type="text"
          value={query}
          onChange={(e) => setQuery(e.target.value)}
          onKeyDown={(e) => e.key === 'Enter' && handleSearch()}
          placeholder={placeholder}
          className="form-input pl-10"
        />
        <span className="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">🔍</span>
      </div>
      {filters?.map((filter) => (
        <select
          key={filter.label}
          value={filterValues[filter.label] || ''}
          onChange={(e) => setFilterValues({ ...filterValues, [filter.label]: e.target.value })}
          className="form-input w-auto"
        >
          <option value="">All {filter.label}</option>
          {filter.options.map((opt) => (
            <option key={opt.value} value={opt.value}>{opt.label}</option>
          ))}
        </select>
      ))}
      <button onClick={handleSearch} className="btn-primary">Search</button>
    </div>
  );
};

export default SearchBar;
