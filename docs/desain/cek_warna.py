import math
def lin(c): c/=255; return c/12.92 if c<=0.04045 else ((c+0.055)/1.055)**2.4
def unlin(c): c=max(0,min(1,c)); return 255*(12.92*c if c<=0.0031308 else 1.055*c**(1/2.4)-0.055)
def hx(h): h=h.lstrip('#'); return [int(h[i:i+2],16) for i in (0,2,4)]
def L(rgb): r,g,b=[lin(c) for c in rgb]; return 0.2126*r+0.7152*g+0.0722*b
def cr(a,b): la,lb=sorted([L(a),L(b)]); return (lb+0.05)/(la+0.05)
M={'deuter':[[0.367322,0.860646,-0.227968],[0.280085,0.672501,0.047413],[-0.011820,0.042940,0.968881]],
   'protan':[[0.152286,1.052583,-0.204868],[0.114503,0.786281,0.099216],[-0.003882,-0.048116,1.051998]]}
def sim(rgb,k):
    v=[lin(c) for c in rgb]; m=M[k]; return [unlin(sum(m[i][j]*v[j] for j in range(3))) for i in range(3)]
def lab(rgb):
    r,g,b=[lin(c) for c in rgb]
    X=(0.4124*r+0.3576*g+0.1805*b)/0.95047;Y=0.2126*r+0.7152*g+0.0722*b;Z=(0.0193*r+0.1192*g+0.9505*b)/1.08883
    f=lambda t: t**(1/3) if t>0.008856 else 7.787*t+16/116
    return 116*f(Y)-16,500*(f(X)-f(Y)),200*(f(Y)-f(Z))
def dE(a,b): return math.dist(lab(a),lab(b))
W=hx('#FFFFFF'); BG=hx('#F6F5F0')
POS, NEG = '#0F7A6C', '#C2410C'  # warna saldo di tailwind.config.js

if __name__ == "__main__":
    a, b = hx(POS), hx(NEG)
    print(f"saldo positif {POS}: kontras {cr(a, W):.2f} (putih) / {cr(a, BG):.2f} (latar)")
    print(f"saldo negatif {NEG}: kontras {cr(b, W):.2f} (putih) / {cr(b, BG):.2f} (latar)")
    print(f"dE positif-negatif: normal {dE(a, b):.1f}, deuteranopia {dE(sim(a, 'deuter'), sim(b, 'deuter')):.1f}, protanopia {dE(sim(a, 'protan'), sim(b, 'protan')):.1f}")
    for n, h in [('utama', '#1F3A32'), ('teks abu-abu', '#5F5B55'), ('teks', '#1C1B19')]:
        print(f"{n} {h}: kontras {cr(hx(h), W):.2f} (putih) / {cr(hx(h), BG):.2f} (latar)")
    print(f"teks menunggu #6B4E0E di #FBF1D6: kontras {cr(hx('#6B4E0E'), hx('#FBF1D6')):.2f}")
