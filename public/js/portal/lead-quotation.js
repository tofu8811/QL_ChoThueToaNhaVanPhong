if (typeof window.moSearchableSelect !== 'function') {
      window.moSearchableSelect = function(config) {
        return {
          open: false,
          search: '',
          highlightedIndex: -1,
          items: config.items || [],
          defaultLabel: config.defaultLabel || '',
          wireProp: config.wireProp,
          selectedValue: config.initialValue ?? null,

          init() {
            this.$watch('$wire.' + this.wireProp, (val) => {
              this.selectedValue = val ?? null;
            });
          },

          get currentLabel() {
            let val = this.selectedValue;
            if (val === null || val === undefined || val === '') {
              return this.defaultLabel;
            }
            let found = this.items.find(i => String(i.value) === String(val));
            return found ? found.label : this.defaultLabel;
          },

          get filteredItems() {
            if (!this.search || !this.search.trim()) {
              return this.items;
            }
            let s = this.removeTones(this.search);
            return this.items.filter(item => {
              let t = this.removeTones(item.label);
              return t.includes(s) || item.label.toLowerCase().includes(this.search.toLowerCase());
            });
          },

          removeTones(str) {
            if (!str) return '';
            str = String(str).toLowerCase();
            str = str.replace(/à|á|ạ|ả|ã|â|ầ|ấ|ậ|ẩ|ẫ|ă|ằ|ắ|ặ|ẳ|ẵ/g, 'a');
            str = str.replace(/è|é|ẹ|ẻ|ẽ|ê|ề|ế|ệ|ể|ễ/g, 'e');
            str = str.replace(/ì|í|ị|ỉ|ĩ/g, 'i');
            str = str.replace(/ò|ó|ọ|ỏ|õ|ô|ồ|ố|ộ|ổ|ỗ|ơ|ờ|ớ|ợ|ở|ỡ/g, 'o');
            str = str.replace(/ù|ú|ụ|ủ|ũ|ư|ừ|ứ|ự|ử|ữ/g, 'u');
            str = str.replace(/ỳ|ý|ỵ|ỷ|ỹ/g, 'y');
            str = str.replace(/đ|Đ/g, 'd');
            str = str.normalize('NFD').replace(/[\u0300-\u036f]/g, '');
            return str.trim();
          },

          toggle() {
            this.open = !this.open;
            if (this.open) {
              this.search = '';
              this.highlightedIndex = -1;
              this.$nextTick(() => {
                this.$refs.searchInput?.focus();
              });
            }
          },

          close() {
            this.open = false;
            this.search = '';
            this.highlightedIndex = -1;
          },

          select(val) {
            let cleanVal = (val === '' || val === null || val === undefined) ? null : val;
            this.selectedValue = cleanVal;
            this.$wire.set(this.wireProp, cleanVal);
            this.close();
          },

          onKeyDown(e) {
            if (!this.open) {
              if (e.key === 'ArrowDown' || e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                this.toggle();
              }
              return;
            }
            if (e.key === 'ArrowDown') {
              e.preventDefault();
              if (this.highlightedIndex < this.filteredItems.length - 1) {
                this.highlightedIndex++;
                this.scrollHighlightedIntoView();
              }
            } else if (e.key === 'ArrowUp') {
              e.preventDefault();
              if (this.highlightedIndex > 0) {
                this.highlightedIndex--;
                this.scrollHighlightedIntoView();
              }
            } else if (e.key === 'Enter') {
              e.preventDefault();
              if (this.highlightedIndex >= 0 && this.highlightedIndex < this.filteredItems.length) {
                this.select(this.filteredItems[this.highlightedIndex].value);
              } else if (this.filteredItems.length === 1) {
                this.select(this.filteredItems[0].value);
              }
            } else if (e.key === 'Escape') {
              e.preventDefault();
              this.close();
            }
          },

          scrollHighlightedIntoView() {
            this.$nextTick(() => {
              let el = this.$refs.optionsList?.querySelector('.is-highlighted');
              el?.scrollIntoView({ block: 'nearest' });
            });
          }
        };
      };
    }
