import { useEffect, useId, useRef, useState } from 'react';
import { __, sprintf } from '@wordpress/i18n';
import { decodeEntities } from '@wordpress/html-entities';

import './CategorySelect.scss';

// Lower case, without accents.
const normalize = text => text.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');

/**
 * Searchable multi-select for the product categories.
 *
 * The value is saved in post content (selectedCategories) and read by PHP: it must stay an array of
 * category slugs, exactly as the REST API returns them.
 *
 * @props value: Selected slugs (String[]), undefined while the categories load
 * @props onChange: Receives the new array of slugs (Function)
 * @props options: [{ label, value }], undefined while the categories load
 */
const CategorySelect = ({ value, onChange, options }) => {
	const selected = value || [];
	const items = (options || []).map(option => ({ ...option, label: decodeEntities(option.label) }));

	const [isOpen, setIsOpen] = useState(false);
	const [search, setSearch] = useState('');
	const [active, setActive] = useState(null);

	const id = useId();
	const toggleEl = useRef(null);
	const searchEl = useRef(null);
	const activeEl = useRef(null);

	const visible = items.filter(item => normalize(item.label).includes(normalize(search.trim())));
	const selectable = visible.filter(item => !selected.includes(item.value));
	const optionId = slug => `${id}-option-${items.findIndex(item => item.value === slug)}`;

	useEffect(() => {
		if (isOpen) {
			searchEl.current?.focus();
		}
	}, [isOpen]);

	useEffect(() => {
		activeEl.current?.scrollIntoView({ block: 'nearest' });
	}, [active]);

	const close = () => {
		setIsOpen(false);
		setSearch('');
		setActive(null);
	};

	const closeAndFocus = () => {
		close();
		toggleEl.current?.focus();
	};

	const add = slug => {
		if (!selected.includes(slug)) {
			onChange([...selected, slug]);
		}
		closeAndFocus();
	};

	const remove = slug => {
		onChange(selected.filter(item => item !== slug));
		toggleEl.current?.focus();
	};

	const onKeyDown = e => {
		// Enter and the arrows belong to the input method while it composes a character.
		if (e.nativeEvent.isComposing) {
			return;
		}

		if ('Escape' === e.key) {
			e.preventDefault();
			e.stopPropagation();
			closeAndFocus();
		} else if ('ArrowDown' === e.key || 'ArrowUp' === e.key) {
			e.preventDefault();
			if (selectable.length) {
				const index = selectable.findIndex(item => item.value === active);
				const next = 'ArrowDown' === e.key ? index + 1 : (index < 0 ? selectable.length : index) - 1;
				setActive(selectable[(next + selectable.length) % selectable.length].value);
			}
		} else if ('Enter' === e.key) {
			e.preventDefault();
			if (selectable.some(item => item.value === active)) {
				add(active);
			}
		}
	};

	// Focus went outside the control (also into the editor canvas, which is an iframe).
	const onBlur = e => {
		if (isOpen && !e.currentTarget.contains(e.relatedTarget)) {
			close();
		}
	};

	// Keeps the focus where it is, so that a click inside the control does not count as leaving it.
	const keepFocus = e => e.preventDefault();

	return <div className='ppblockCategorySelect' onBlur={onBlur}>
		<button
			ref={toggleEl}
			type='button'
			className='ppblockCategoryToggle'
			aria-label={__('Select Categories:', 'popular-products-block')}
			aria-haspopup='listbox'
			aria-expanded={isOpen}
			onMouseDown={keepFocus}
			onClick={() => isOpen ? closeAndFocus() : setIsOpen(true)}
		/>

		{items.length > 0 && selected.map(slug => {
			const label = items.find(item => item.value === slug)?.label || slug;

			return <span key={slug} className='ppblockCategoryTag'>
				{label}
				<button
					type='button'
					className='ppblockCategoryRemove'
					/* translators: %s: category name */
					aria-label={sprintf(__('Remove %s', 'popular-products-block'), label)}
					onMouseDown={keepFocus}
					onClick={() => remove(slug)}
				/>
			</span>;
		})}

		{isOpen && <div className='ppblockCategoryDropdown'>
			<input
				ref={searchEl}
				type='text'
				className='ppblockCategorySearch'
				role='combobox'
				aria-label={__('Search categories', 'popular-products-block')}
				aria-autocomplete='list'
				aria-expanded={true}
				aria-controls={`${id}-list`}
				aria-activedescendant={selectable.some(item => item.value === active) ? optionId(active) : undefined}
				autoComplete='off'
				value={search}
				onChange={e => { setSearch(e.target.value); setActive(null); }}
				onKeyDown={onKeyDown}
			/>

			<div id={`${id}-list`} role='listbox' aria-multiselectable='true' aria-label={__('Select Categories:', 'popular-products-block')} onMouseDown={keepFocus}>
				{visible.map(item => {
					const isSelected = selected.includes(item.value);
					const isActive = !isSelected && item.value === active;

					return <div
						key={item.value}
						id={optionId(item.value)}
						ref={isActive ? activeEl : null}
						role='option'
						aria-selected={isSelected}
						className={`ppblockCategoryOption${isSelected ? ' isSelected' : ''}${isActive ? ' isActive' : ''}`}
						onClick={() => add(item.value)}
					>{item.label}</div>;
				})}
			</div>

			{options && !visible.length && <p className='ppblockCategoryEmpty' role='status'>{__('No categories found.', 'popular-products-block')}</p>}
		</div>}
	</div>;
};
export default CategorySelect;
