"""Dev helper: (re)generates the flexible-content layouts in acf-json/group_lan_page_sections.json.
Run:  python scripts/acf_layouts.py   (from the theme root). Layouts are declared in LAYOUTS below."""
import json, os, sys

PATH = os.path.join(os.path.dirname(__file__), '..', 'acf-json', 'group_lan_page_sections.json')

def f(ns, name, label, type_, **kw):
    d = {'key': f'field_lan_{ns}_{name}', 'label': label, 'name': name, 'aria-label': '', 'type': type_}
    d.update(kw)
    return d

def text(l, n, label, **kw): return f(l, n, label, 'text', **kw)
def area(l, n, label, rows=3, **kw): return f(l, n, label, 'textarea', rows=rows, new_lines='', **kw)
def title_editor(l, n, label, **kw): return f(l, n, label, 'wysiwyg', tabs='all', toolbar='basic', media_upload=0, delay=0, **kw)
def image(l, n, label, **kw): return f(l, n, label, 'image', return_format='id', preview_size='medium', library='all', **kw)
def select(l, n, label, choices, **kw): return f(l, n, label, 'select', choices=choices, default_value=list(choices)[0], return_format='value', **kw)
def repeater(l, n, label, subs, **kw):
    kw.setdefault('button_label', 'Додати')
    return f(l, n, label, 'repeater', layout='block', sub_fields=subs, **kw)

def layout(name, label, fields):
    return {'key': f'layout_lan_{name}', 'name': name, 'label': label, 'display': 'block', 'sub_fields': fields, 'min': '', 'max': ''}

L = 'cycle_diagram'
cycle = layout(L, 'Цикл (діаграма по колу)', [
    area(L, 'title', 'Заголовок', rows=2),
    repeater(L, 'steps', 'Кроки (за годинниковою стрілкою від верхнього)', [
        image(L, 'step_image', 'Фото'),
        text(L, 'step_title', 'Заголовок'),
        area(L, 'step_text', 'Текст', rows=4),
    ], min=5, max=5, button_label='Додати крок'),
])

L = 'cards_grid'
cards = layout(L, 'Картки (сітка)', [
    text(L, 'title', 'Заголовок'),
    area(L, 'subtitle', 'Підзаголовок (новий рядок = перенос рядка на мобілі; на десктопі текст в один рядок)', rows=2),
    select(L, 'variant', 'Вигляд карток', {'horizontal': 'Горизонтальні (фото + текст)', 'vertical': 'Вертикальні (іконка зверху)'}),
    repeater(L, 'cards', 'Картки', [
        image(L, 'card_image', 'Фото (горизонтальні) / SVG-прикраса (вертикальні, не обов’язково)'),
        text(L, 'card_title', 'Заголовок'),
        area(L, 'card_text', 'Текст', rows=3),
    ], button_label='Додати картку'),
])

L = 'quote_person'
quote = layout(L, 'Цитата з фото', [
    select(L, 'variant', 'Вигляд', {'dark': 'Темна (зелений фон, кнопка)', 'light': 'Світла (без кнопки)'}),
    text(L, 'title', 'Заголовок'),
    area(L, 'text', 'Текст (абзаци розділяйте порожнім рядком)', rows=8),
    text(L, 'name', 'Ім’я'),
    text(L, 'role', 'Посада'),
    text(L, 'button_label', 'Текст кнопки'),
    text(L, 'button_url', 'Посилання кнопки'),
    image(L, 'photo', 'Фото'),
])

L = 'contact_form'
contact = layout(L, 'Контактна форма', [
    select(L, 'variant', 'Розкладка', {'home': 'Головна (низька)', 'tall': 'Висока (довгий текст зліва)', 'contacts': 'Сторінка «Контакти»'}),
    text(L, 'title', 'Заголовок'),
    area(L, 'text', 'Текст (абзаци розділяйте порожнім рядком) — для «Контактів» адреса, email і телефон беруться з налаштувань сайту', rows=5),
])

L = 'dark_band'
band = layout(L, 'Темна смуга', [
    text(L, 'title', 'Заголовок'),
    select(L, 'bg_color', 'Колір смуги', {'ink': 'Чорний', 'green': 'Зелений'}),
    select(L, 'space_top', 'Відступ зверху', {'120': '120 px', '0': 'Без відступу'}),
    select(L, 'title_color', 'Колір заголовка', {'yellow': 'Жовтий', 'light': 'Світлий'}),
    area(L, 'lead', 'Жовті рядки під заголовком (кожен з нового рядка)', rows=3),
    area(L, 'text', 'Текст (абзаци розділяйте порожнім рядком)', rows=6),
    text(L, 'button_label', 'Текст кнопки'),
    text(L, 'button_url', 'Посилання кнопки'),
    image(L, 'bg', 'Фонове фото'),
    select(L, 'bg_opacity', 'Прозорість фото', {'20': '20 %', '25': '25 %', '30': '30 %'}),
    select(L, 'height', 'Висота смуги', {'408': 'Низька (408 px)', '462': 'Середня (462 px)', '518': 'Висока (518 px)'}),
    select(L, 'right', 'Права колонка', {'none': 'Порожньо', 'news': 'Остання новина', 'text': 'Текст', 'image': 'Фото'}),
    area(L, 'right_text', 'Права колонка: текст (абзаци розділяйте порожнім рядком)', rows=6),
    image(L, 'right_image', 'Права колонка: фото'),
])

L = 'intro_split'
intro = layout(L, 'Вступ (заголовок + текст)', [
    title_editor(L, 'title', 'Заголовок (Enter / Shift+Enter або вкладка «Текст» з <br> — перенос рядка)'),
    area(L, 'text', 'Текст (абзаци розділяйте порожнім рядком)', rows=10),
])

L = 'timeline'
timeline = layout(L, 'Історія (таймлайн)', [
    text(L, 'title', 'Заголовок'),
    repeater(L, 'entries', 'Події (зверху вниз; ліво/право чергуються)', [
        text(L, 'entry_title', 'Рік — заголовок'),
        area(L, 'entry_text', 'Текст', rows=4),
    ], min=6, max=6, button_label='Додати подію'),
])

L = 'principles_list'
principles = layout(L, 'Принципи (список)', [
    text(L, 'title', 'Заголовок'),
    repeater(L, 'items', 'Принципи', [
        text(L, 'item_title', 'Заголовок'),
        area(L, 'item_text', 'Текст (абзаци розділяйте порожнім рядком)', rows=4),
    ], button_label='Додати принцип'),
])

L = 'text_media'
textmedia = layout(L, 'Текст + ілюстрація', [
    area(L, 'title', 'Заголовок', rows=2),
    area(L, 'text', 'Текст (абзаци розділяйте порожнім рядком)', rows=8),
])

L = 'media_columns'
media = layout(L, 'Дві колонки з фото', [
    repeater(L, 'columns', 'Колонки', [
        image(L, 'col_image', 'Фото'),
        text(L, 'col_label', 'Напис на фото'),
        text(L, 'col_title', 'Заголовок'),
        area(L, 'col_text', 'Текст (абзаци — порожній рядок; списки — рядки з «- »)', rows=12),
    ], min=2, max=2, button_label='Додати колонку'),
])

L = 'news_list'
news = layout(L, 'Список новин', [
    text(L, 'title', 'Заголовок'),
])

L = 'team_grid'
team = layout(L, 'Команда (картки)', [
    repeater(L, 'members', 'Люди (по 4 у рядку, останній рядок по центру)', [
        image(L, 'member_avatar', 'Аватар (SVG, висота 120 px)'),
        text(L, 'member_name', 'Ім’я'),
        text(L, 'member_role', 'Посада'),
    ], button_label='Додати людину'),
])

LAYOUTS = [cycle, cards, quote, contact, band, intro, timeline, principles, textmedia, media, news, team]

def main():
    p = os.path.abspath(PATH)
    d = json.load(open(p, encoding='utf8'))
    fc = d['fields'][0]
    for lay in LAYOUTS:
        fc['layouts'][lay['key']] = lay
    import time
    d['modified'] = int(time.time())
    json.dump(d, open(p, 'w', encoding='utf8'), ensure_ascii=False, indent='\t')
    print('layouts:', ', '.join(v['name'] for v in fc['layouts'].values()))

if __name__ == '__main__':
    main()
